<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\ProductScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class ScanWorkflowController extends Controller
{
    private const ANGLES = [
        'foto_atas' => 'atas',
        'foto_kanan' => 'kanan',
        'foto_kiri' => 'kiri',
    ];

    private function scans(Request $r)
    {
        return $r->user('merchant')->scans();
    }

    private function rules(): array
    {
        return [
            'nama_produk' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'required|string|max:10000',
            'stok' => 'required|integer|min:1|max:99999999',
            'satuan' => 'required|string|max:30',
            'harga_normal' => 'required|integer|min:1|max:9999999999',
            'harga_jual' => 'required|integer|min:1|max:9999999999|lte:harga_normal',
            'kondisi_penyimpanan' => 'required|in:freezer,kulkas,suhu_ruang',
            'catatan_penjual' => 'nullable|string|max:4000',
            'kondisi_penjual' => 'nullable|string|max:2000',
        ];
    }

    public function show(Request $r, $id)
    {
        $scan = $this->scans($r)->findOrFail($id);
        if ($r->has('photo_data')) {
            $angle = $r->query('photo_data');
            abort_unless(is_string($angle) && in_array($angle, self::ANGLES, true), 404);
            $path = $scan->{'foto_' . $angle};
            $disk = Storage::disk('local');
            abort_unless($path && $disk->exists($path), 404);
            $bytes = $disk->get($path);
            $info = is_string($bytes) ? @getimagesizefromstring($bytes) : false;
            abort_unless($info && in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true), 415);
            return response()->json(['src' => 'data:' . $info['mime'] . ';base64,' . base64_encode($bytes)])
                ->header('Cache-Control', 'private, no-store');
        }
        return response()->json($scan);
    }

    /*
    |--------------------------------------------------------------------------
    | Menampilkan Foto Hasil Scan
    |--------------------------------------------------------------------------
    */

    public function photo(Request $r, $id, $angle)
    {
        abort_unless(in_array($angle, self::ANGLES, true), 404);
        $scan = $this->scans($r)->findOrFail($id);
        $path = $scan->{'foto_' . $angle};
        abort_unless($path && Storage::disk('local')->exists($path), 404);
        return Storage::disk('local')->response($path);
    }

    /*
    |--------------------------------------------------------------------------
    | Analisis Ulang
    |--------------------------------------------------------------------------
    */

    public function reanalyze(
        Request $r,
        $id,
        \App\Services\GeminiService $gemini
    ) {
        abort(410, 'Fitur analisis ulang tidak tersedia.');
    }

    /*
    |--------------------------------------------------------------------------
    | Memperbarui Data Scan
    |--------------------------------------------------------------------------
    */

    public function update(Request $r, $id)
    {
        $rules = array_map(
            fn ($rule) => 'sometimes|nullable|' . str_replace(
                [
                    'required|',
                    'nullable|',
                    '|lte:harga_normal',
                ],
                '',
                $rule
            ),
            $this->rules()
        );

        $data = $r->validate($rules);

        $scan = DB::transaction(function () use ($r, $id, $data) {
            $s = $this->scans($r)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_if(
                $s->product_id,
                409,
                'Produk sudah diterbitkan. Edit melalui menu produk.'
            );

            $s->data_penjual = array_replace(
                $s->data_penjual ?? [],
                $data
            );

            $s->save();

            return $s;
        });

        return response()->json($scan);
    }

    /*
    |--------------------------------------------------------------------------
    | Menghapus Draft Scan
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $r, $id)
    {
        $paths = DB::transaction(function () use ($r, $id) {
            $s = $this->scans($r)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_if(
                $s->product_id,
                409,
                'Scan produk terbit tidak dapat dihapus.'
            );

            $paths = array_filter([
                $s->foto_atas,
                $s->foto_kanan,
                $s->foto_kiri,
            ]);

            $s->delete();

            return $paths;
        });

        Storage::disk('local')->delete(
            array_values($paths)
        );

        return response()->json([
            'message' => 'Draft dihapus.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Publikasi Produk
    |--------------------------------------------------------------------------
    */

    public function publish(Request $r, $id)
    {
        $paths = [];

        try {
            $product = DB::transaction(
                function () use ($r, $id, &$paths) {
                    $s = $this->scans($r)
                        ->lockForUpdate()
                        ->findOrFail($id);

                    // Mencegah publikasi produk yang sama dua kali.
                    if ($s->product_id) {
                        return $r->user('merchant')
                            ->products()
                            ->with('images')
                            ->findOrFail($s->product_id);
                    }

                    // Memastikan analisis visual telah selesai.
                    abort_unless(
                        $s->status === 'selesai'
                        && is_array($s->hasil_analisis)
                        && ($s->hasil_analisis['memadai'] ?? false)
                        && $s->skor_kualitas !== null,
                        422,
                        'Analisis visual belum berhasil.'
                    );

                    // Grade E dapat dipublikasikan untuk nonkonsumsi manusia.
                    $nonFood =
                        strtoupper((string) $s->grade) === 'E'
                        || (float) $s->skor_kualitas < 40;

                    $r->validate([
                        'konfirmasi_kondisi' => 'accepted',
                    ]);

                    abort_if(
                        !$nonFood && preg_match(
                            '/\b(tidak layak (?:untuk )?dikonsumsi|pembusukan parah|busuk dan berjamur|buang seluruh)\b/iu',
                            ($s->kondisi_visual ?? '') . ' '
                            . ($s->rekomendasi_ai ?? '')
                        ),
                        422,
                        'Hasil analisis menunjukkan pangan tidak layak konsumsi. Simpan sebagai draft dan periksa kembali.'
                    );

                    // Validasi data produk.
                    $data = validator(
                        array_replace(
                            $s->data_penjual ?? [],
                            $r->only(array_keys($this->rules()))
                        ),
                        $this->rules()
                    )->validate();

                    if ($nonFood) {
                        $data['deskripsi'] =
                            'KHUSUS NONKONSUMSI MANUSIA. '
                            . 'Produk busuk atau berjamur tidak boleh dijadikan pakan. '
                            . $data['deskripsi'];
                    }

                    $notes = $data['catatan_penjual'] ?? null;
                    $condition = $data['kondisi_penjual'] ?? null;

                    $s->data_penjual = $data;

                    unset(
                        $data['catatan_penjual'],
                        $data['kondisi_penjual']
                    );

                    // Menyimpan produk ke database.
                    $p = $r->user('merchant')
                        ->products()
                        ->create($data + [
                            'grade' => $s->grade,
                            'skor_kualitas' => $s->skor_kualitas,
                            'catatan_ai' => $s->catatan_ai,
                            'waktu_scan' => $s->waktu_scan,
                            'status' => 'aktif',
                        ]);

                    // Menyalin foto scan ke storage publik.
                    foreach (self::ANGLES as $field => $angle) {
                        $source = $s->{$field};

                        abort_unless(
                            $source
                            && Storage::disk('local')->exists($source),
                            422,
                            'Foto scan tidak ditemukan.'
                        );

                        $ext = pathinfo(
                            $source,
                            PATHINFO_EXTENSION
                        );

                        $dest = 'products/'
                            . $r->user('merchant')->id
                            . '/'
                            . \Illuminate\Support\Str::uuid()
                            . '.'
                            . $ext;

                        $paths[] = $dest;

                        if (!Storage::disk('public')->put(
                            $dest,
                            Storage::disk('local')->get($source)
                        )) {
                            throw new \RuntimeException(
                                'Gagal menyimpan foto produk.'
                            );
                        }

                        $p->images()->create([
                            'foto_produk' => $dest,
                            'sudut_foto' => $angle,
                        ]);
                    }

                    // Menghubungkan hasil scan dengan produk.
                    $s->product_id = $p->id;
                    $s->save();

                    return $p->load('images');
                }
            );
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($paths);

            throw $e;
        }

        $r->session()->flash(
            'status',
            'Produk berhasil dipublikasikan.'
        );

        return response()->json([
            'message' => 'Produk tersimpan di toko.',
            'produk' => $product,
        ]);
    }
}
