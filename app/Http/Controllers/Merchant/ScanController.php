<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ScanController extends Controller
{
    public function index(Request $r)
    {
        $target = $r->filled('produk') ? $r->user('merchant')->products()->findOrFail($r->query('produk')) : null;
        return view('merchant.scan', ['rescanProduct' => $target, 'inactiveIds' => $r->user('merchant')->products()->where('status', 'nonaktif')->pluck('id')->all(), 'categories' => \App\Models\Category::orderBy('nama_kategori')->get(), 'scans' => Schema::hasTable('product_scans') ? $r->user('merchant')->scans()->whereNotIn('status', ['rescan_pending', 'rescan_superseded'])->latest()->get() : collect()]);
    }

    public function store(Request $r, GeminiService $gemini)
    {
        $rules = ['nama_produk' => 'nullable|string|max:70'];
        $angles = ['foto_atas', 'foto_kanan', 'foto_kiri'];
        foreach ($angles as $k) {
            $rules[$k] = 'required|image|mimes:jpeg,png,webp|max:5120';
        }
        $v = $r->validate($rules);
        if (!Schema::hasTable('product_scans')) {
            return response()->json(['message' => 'Tabel product_scans belum tersedia. Jalankan migration Scan AI.'], 503);
        }
        $photos = [];
        foreach ($angles as $k) {
            $photos[$k] = $r->file($k);
        }
        try {
            $result = $gemini->analyze($photos, $v['nama_produk'] ?? null);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        $paths = [];
        try {
            foreach ($photos as $k => $photo) {
                $path = $photo->store('scans/'.$r->user('merchant')->id, 'local');
                if (!$path) {
                    throw new \RuntimeException('Storage gagal');
                }$paths[$k] = $path;
            }
            $scan = $r->user('merchant')->scans()->create($paths + ['nama_produk' => $result['nama_produk'], 'grade' => $result['grade'], 'skor_kualitas' => $result['skor_kualitas'], 'catatan_ai' => $result['catatan_ai'], 'kondisi_visual' => $result['kondisi'], 'rekomendasi_ai' => $result['rekomendasi'], 'hasil_analisis' => $result, 'model_ai' => $result['model_ai'] ?? config('services.gemini.model'), 'waktu_scan' => now(), 'status' => 'selesai']);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete(array_values($paths));
            report($e);
            return response()->json(['message' => 'Hasil belum tersimpan. Periksa database dan storage.'], 500);
        }
        if (!$r->expectsJson()) {
            return redirect()->route('merchant.scan', ['scan' => $scan->id])->with('status', 'Analisis berhasil disimpan.');
        }
        return response()->json(['message' => 'Analisis berhasil disimpan.', 'hasil' => $result, 'id' => $scan->id]);
    }
}
