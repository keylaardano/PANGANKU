<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class ProductController extends Controller
{
    private function categoryGroups()
    {
        $groups = ['sayuran' => ['sayur', 'sayuran'], 'buah' => ['buah', 'buah-buahan', 'buah buahan'], 'roti' => ['roti', 'roti dan kue', 'roti dan pastri', 'roti dan pastry'], 'siap' => ['makanan siap saji', 'makanan siap makan']];
        $result = array_fill_keys(['sayuran', 'buah', 'roti', 'siap', 'lainnya'], []);
        foreach (Category::all() as $category) {
            $name = strtolower(trim($category->nama_kategori));
            $key = 'lainnya';
            foreach ($groups as $group => $names) {
                if (in_array($name, $names, true)) {
                    $key = $group;
                    break;
                }
            }$result[$key][] = $category->id;
        }return $result;
    }

    public function index(Request $r)
    {
        $m = $r->user('merchant');
        $q = $m->products()->with(['category', 'images'])->withSum(['orderItems as terjual' => fn ($q) => $q->where('status_pengambilan', 'selesai')], 'jumlah');
        if (in_array($r->input('status'), ['aktif', 'nonaktif', 'habis', 'perlu_cek'])) {
            $q->where('status', $r->input('status'));
        } $groups = $this->categoryGroups();
        $group = $r->input('kategori');
        if (is_string($group) && array_key_exists($group, $groups)) {
            $q->whereIn('category_id', $groups[$group]);
        } elseif ($r->filled('category_id')) {
            $q->where('category_id', $r->input('category_id'));
        } if ($r->filled('cari')) {
            $q->where('nama_produk', 'like', '%'.$r->input('cari').'%');
        } if (in_array($r->input('grade'), ['A', 'B', 'C', 'D', 'E'])) {
            $q->where('grade', $r->input('grade'));
        } $sort = ['harga' => ['harga_jual', 'desc'], 'stok' => ['stok', 'asc'], 'nama' => ['nama_produk', 'asc'], 'grade' => ['grade', 'asc']][$r->input('urut')] ?? ['id', 'desc'];
        $produk = $q->orderBy(...$sort)->get()->map(function ($p) {
            $p->nama = $p->nama_produk;
            $p->harga = $p->harga_jual;
            $p->kategori = $p->category?->nama_kategori;
            $p->foto = ($p->images->firstWhere('sudut_foto', 'atas') ?? $p->images->first())?->foto_produk;
            $photo = $p->images->firstWhere('sudut_foto', 'atas') ?? $p->images->first();
            $p->foto_url = $photo ? route('merchant.photo', $photo->id) : null;
            return $p;
        });
        return view('merchant.produk', ['produk' => $produk, 'totalProduk' => $m->products()->count(), 'counts' => $m->products()->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status'), 'totalAktif' => $m->products()->where('status', 'aktif')->count(), 'categories' => Category::orderBy('nama_kategori')->get()]);
    }

    private function data(Request $r)
    {
        return $r->validate(['category_id' => 'required|exists:categories,id', 'nama_produk' => 'required|string|max:150', 'deskripsi' => 'nullable|string', 'stok' => 'required|integer|min:0|max:99999999', 'satuan' => 'required|string|max:30', 'kondisi_penyimpanan' => 'required|in:freezer,kulkas,suhu_ruang', 'harga_normal' => 'required|integer|min:0|max:9999999999', 'harga_jual' => 'required|integer|min:0|lte:harga_normal', 'grade' => 'nullable|in:A,B,C,D,E', 'foto_atas' => 'nullable|image|mimes:jpeg,png,webp|max:5120', 'foto_kanan' => 'nullable|image|mimes:jpeg,png,webp|max:5120', 'foto_kiri' => 'nullable|image|mimes:jpeg,png,webp|max:5120']);
    }

    private function save(Request $r, Product $p)
    {
        $r->validate(['grade' => 'prohibited', 'foto_atas' => 'prohibited', 'foto_kanan' => 'prohibited', 'foto_kiri' => 'prohibited']);
        $v = $this->data($r);
        $notes = $r->validate(['kondisi_penjual' => 'sometimes|nullable|string|max:2000', 'catatan_penjual' => 'sometimes|nullable|string|max:4000']);
        $r->validate(['publication_present' => 'sometimes|in:1', 'publication_active' => 'sometimes|in:1']);
        $publication = $r->input('publication_present') === '1' ? $r->boolean('publication_active') : null;
        $files = [];
        foreach (['atas', 'kanan', 'kiri'] as $angle) {
            unset($v['foto_'.$angle]);
        }
        try {
            foreach (['atas', 'kanan', 'kiri'] as $angle) {
                if ($r->hasFile('foto_'.$angle)) {
                    $path = $r->file('foto_'.$angle)->store('products/'.$p->merchant_id, 'public');
                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan foto.');
                    } $files[$angle] = $path;
                }
            }
            DB::transaction(function () use ($p, $v, $files, $publication, $notes) {
                $p = Product::whereKey($p->id)->lockForUpdate()->firstOrFail();
                $grade = $v['grade'] ?? $p->grade;
                if ($p->grade && $grade && strcmp($grade, $p->grade) < 0) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['grade' => 'Grade tidak dapat dinaikkan secara manual.']);
                } $v['grade'] = $grade;
                if ($grade === 'E' || ($p->skor_kualitas !== null && $p->skor_kualitas < 40)) {
                    $prefix = 'KHUSUS NONKONSUMSI MANUSIA. Produk busuk atau berjamur tidak boleh dijadikan pakan. ';
                    if (!str_starts_with($v['deskripsi'] ?? '', $prefix)) {
                        $v['deskripsi'] = $prefix.($v['deskripsi'] ?? '');
                    }
                }
                $changed = $grade !== $p->grade || count($files) > 0;
                $p->fill($v);
                $p->grade = $grade;
                if ($p->stok == 0 && $p->status === 'aktif') {
                    $p->status = 'habis';
                } elseif (($changed && $p->status === 'aktif') || ($p->stok > 0 && $p->status === 'habis')) {
                    $p->status = 'perlu_cek';
                } if ($publication === false) {
                    $p->status = 'nonaktif';
                } elseif ($publication === true) {
                    if ($p->stok <= 0) {
                        $p->status = 'habis';
                    } elseif ($changed) {
                        $p->status = 'perlu_cek';
                    } elseif (!in_array($p->grade, ['A', 'B', 'C', 'D', 'E'], true) || !$p->waktu_scan || $p->skor_kualitas === null || ($p->grade === 'E' && !str_starts_with($p->deskripsi ?? '', 'KHUSUS NONKONSUMSI MANUSIA'))) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['status' => 'Periksa kualitas produk sebelum mengaktifkan publikasi.']);
                    } else {
                        $p->status = 'aktif';
                    }
                } $p->save();
                if ($notes) {
                    $scan = ProductScan::where('product_id', $p->id)->where('merchant_id', $p->merchant_id)->where('status', 'selesai')->latest('id')->lockForUpdate()->first();
                    if (!$scan) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['kondisi_penjual' => 'Lakukan Scan Ulang terlebih dahulu.']);
                    } $scan->data_penjual = array_merge($scan->data_penjual ?? [], $notes);
                    $scan->save();
                } foreach ($files as $angle => $path) {
                    $p->images()->updateOrCreate(['sudut_foto' => $angle], ['foto_produk' => $path]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($files as $path) {
                Storage::disk('public')->delete($path);
            }throw $e;
        } return $r->expectsJson() ? response()->json(['message' => 'Perubahan berhasil disimpan.']) : redirect()->route('merchant.produk');
    }

    public function store(Request $r)
    {
        return redirect()->route('merchant.scan');
    }

    public function update(Request $r, $id)
    {
        return $this->save($r, $r->user('merchant')->products()->findOrFail($id));
    }

    public function show(Request $r, $id)
    {
        $p = $r->user('merchant')->products()->with(['category', 'images'])->findOrFail($id);
        $data = ['produk' => $p, 'scan' => $r->user('merchant')->scans()->where('product_id', $p->id)->where('status', 'selesai')->latest('id')->first(), 'pending' => $r->user('merchant')->scans()->where('product_id', $p->id)->whereIn('status', ['rescan_pending', 'rescan_verify'])->latest('id')->first(), 'history' => $r->user('merchant')->scans()->where('product_id', $p->id)->where('status', 'selesai')->latest('id')->get(), 'categories' => Category::orderBy('nama_kategori')->get()];
        return $r->expectsJson() ? response()->json($data) : view('merchant.produk-detail', $data);
    }

    public function destroy(Request $r, $id)
    {
        $p = $r->user('merchant')->products()->findOrFail($id);
        if ($r->input('delete_product') === '1') {
            try {
                DB::transaction(function () use ($r, $id) {
                    $product = $r->user('merchant')->products()->whereKey($id)->lockForUpdate()->firstOrFail();
                    if ($product->orderItems()->exists()) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['produk' => 'Produk memiliki riwayat pesanan. Nonaktifkan produk sebagai gantinya.']);
                    }
                    $product->delete();
                });
            } catch (\Illuminate\Database\QueryException $e) {
                if ((string) $e->getCode() !== '23000') {
                    throw $e;
                } return back()->withErrors(['produk' => 'Produk masih terkait dengan data lain dan tidak dapat dihapus.']);
            }
            return back()->with('status', 'Produk berhasil dihapus.');
        }if ($r->input('activate') === '1') {
            $r->validate(['activate' => 'in:1']);
            if ($p->stok <= 0 || !in_array($p->grade, ['A', 'B', 'C', 'D', 'E'], true) || !$p->waktu_scan || $p->skor_kualitas === null) {
                return back()->withErrors(['status' => 'Periksa stok dan kualitas produk terlebih dahulu.']);
            } if ($p->grade === 'E' && !str_starts_with($p->deskripsi ?? '', 'KHUSUS NONKONSUMSI MANUSIA')) {
                return back()->withErrors(['status' => 'Lengkapi peringatan nonkonsumsi manusia.']);
            } $p->update(['status' => 'aktif']);
            return back()->with('status','Produk diaktifkan.');
        } $p->update(['status' => 'nonaktif']);
        return back()->with('status','Produk dinonaktifkan.');
    }
}
