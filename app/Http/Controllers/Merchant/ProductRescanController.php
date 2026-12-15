<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};

class ProductRescanController extends Controller
{
    public function analyze(Request $r, $id, GeminiService $gemini)
    {
        $m = $r->user('merchant');
        $p = $m->products()->findOrFail($id);
        $photos = $r->validate(['foto_atas' => 'required|image|mimes:jpeg,png,webp|max:5120', 'foto_kanan' => 'required|image|mimes:jpeg,png,webp|max:5120', 'foto_kiri' => 'required|image|mimes:jpeg,png,webp|max:5120', 'batch_sama' => 'accepted']);
        unset($photos['batch_sama']);
        try {
            $a = $gemini->analyze($photos, $p->nama_produk);
        } catch (\RuntimeException $e) {
            return $r->expectsJson() ? response()->json(['message' => $e->getMessage()], 422) : back()->withErrors(['scan' => $e->getMessage()]);
        }
        $paths = [];
        try {
            foreach ($photos as $k => $f) {
                $paths[$k] = $f->store('scans/'.$m->id, 'local');
                if (!$paths[$k]) {
                    throw new \RuntimeException('Gagal menyimpan foto.');
                }
            }
            $s = $m->scans()->make();
            $s->forceFill($paths + ['product_id' => $p->id, 'nama_produk' => $a['nama_produk'], 'grade' => $a['grade'], 'skor_kualitas' => $a['skor_kualitas'], 'catatan_ai' => $a['catatan_ai'], 'kondisi_visual' => $a['kondisi'], 'rekomendasi_ai' => $a['rekomendasi'], 'hasil_analisis' => $a, 'model_ai' => ($a['model_ai'] ?? config('services.gemini.model')), 'waktu_scan' => now(), 'data_penjual' => array_merge(\Illuminate\Support\Arr::only($m->scans()->where('product_id', $p->id)->where('status', 'selesai')->latest('id')->first()?->data_penjual ?? [], ['kondisi_penjual', 'catatan_penjual']), $p->only(['nama_produk', 'category_id', 'stok', 'satuan', 'harga_normal', 'harga_jual', 'kondisi_penyimpanan']), ['harga_normal' => (int) $p->harga_normal, 'harga_jual' => (int) $p->harga_jual, 'stok' => (int) $p->stok, 'deskripsi' => ($a['deskripsi'] ?? '') ?: $p->deskripsi]), 'status' => 'rescan_pending']);
            DB::transaction(function () use ($m, $p, $s) {
                $locked = $m->products()->lockForUpdate()->findOrFail($p->id);
                $m->scans()->where('product_id', $p->id)->where('status', 'rescan_pending')->update(['status' => 'rescan_superseded']);
                $s->save();
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete(array_values($paths));
            throw $e;
        }
        if ($r->expectsJson()) {
            return response()->json(['id' => $s->id, 'hasil' => $a]);
        }
        return back()->with('status', 'Analisis terbaru tersedia. Periksa dan terapkan hasilnya.');
    }

    public function apply(Request $r, $id, $scan)
    {
        $v = $r->validate(['konfirmasi' => 'accepted', 'nama_produk' => 'required|string|max:150', 'category_id' => 'required|exists:categories,id', 'deskripsi' => 'required|string|max:10000', 'stok' => 'required|integer|min:0|max:99999999', 'satuan' => 'required|string|max:30', 'harga_normal' => 'required|integer|min:0|max:9999999999', 'harga_jual' => 'required|integer|min:0|lte:harga_normal', 'kondisi_penyimpanan' => 'required|in:freezer,kulkas,suhu_ruang', 'kondisi_penjual' => 'nullable|string|max:2000', 'catatan_penjual' => 'nullable|string|max:4000']);
        unset($v['konfirmasi']);
        $m = $r->user('merchant');
        $paths = [];
        try {
            DB::transaction(function () use ($m, $id, $scan, $v, &$paths) {
                $p = $m->products()->lockForUpdate()->findOrFail($id);
                $s = $m->scans()->where('product_id', $id)->lockForUpdate()->findOrFail($scan);
                abort_unless($s->status === 'rescan_pending', 409);
                abort_unless(in_array($s->grade, ['A', 'B', 'C', 'D', 'E'], true) && ($s->hasil_analisis['memadai'] ?? false) !== false && is_numeric($s->skor_kualitas) && $s->skor_kualitas >= 0 && $s->skor_kualitas <= 100, 422, 'Hasil analisis belum memadai.');
                $grade = $s->grade;
                if ($p->grade === 'E' && $grade !== 'E') {
                    abort(422, 'Produk Grade E tidak dapat dialihkan ke konsumsi manusia melalui scan visual.');
                } $m->scans()->where('product_id', $id)->where('status', 'rescan_verify')->update(['status' => 'rescan_superseded']);
                foreach (['atas', 'kanan', 'kiri'] as $angle) {
                    $src = $s->{'foto_'.$angle};
                    $dest = 'products/'.$m->id.'/'.\Illuminate\Support\Str::uuid().'.'.pathinfo($src, PATHINFO_EXTENSION);
                    $paths[] = $dest;
                    if (!Storage::disk('public')->put($dest, Storage::disk('local')->get($src))) {
                        throw new \RuntimeException('Gagal menyimpan foto.');
                    }$p->images()->updateOrCreate(['sudut_foto' => $angle], ['foto_produk' => $dest]);
                } $s->data_penjual = $v;
                $p->fill(\Illuminate\Support\Arr::except($v, ['kondisi_penjual', 'catatan_penjual']));
                $p->grade = $grade;
                $p->skor_kualitas = $s->skor_kualitas;
                $p->catatan_ai = $s->catatan_ai;
                $p->waktu_scan = $s->waktu_scan;
                $p->status = $p->stok <= 0 ? 'habis' : (in_array($p->status, ['aktif', 'habis'], true) ? 'aktif' : 'nonaktif');
                if ($grade === 'E' && !str_starts_with($p->deskripsi ?? '', 'KHUSUS NONKONSUMSI MANUSIA')) {
                    $p->deskripsi = 'KHUSUS NONKONSUMSI MANUSIA. Produk busuk atau berjamur tidak boleh dijadikan pakan. '.$p->deskripsi;
                }$p->durasi_simpan_jam = null;
                $p->batas_konsumsi = null;
                $p->save();
                $s->status = 'selesai';
                $s->save();
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($paths);
            throw $e;
        }if ($r->expectsJson()) {
            return response()->json(['redirect' => route('merchant.produk.show',$id)]);
        }return redirect()->route('merchant.produk.show',$id)->with('status','Pemeriksaan dan informasi produk berhasil diperbarui.');
    }
}
