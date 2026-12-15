<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DampakController extends Controller
{
    private array $tagUlasan = [
        'Sangat Segar',
        'Sesuai Deskripsi',
        'Kualitas Baik',
        'Sedikit Layu',
        'Kurang Segar',
    ];

    public function index()
    {
        $userId = Auth::id();

        // Ambil seluruh transaksi, bukan hanya yang sudah dibayar.
        $orders = Order::with('items')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $ulasanList = Ulasan::where('user_id', $userId)
            ->get()
            ->keyBy(fn ($ulasan) =>
                $ulasan->order_id . '-' . $ulasan->merchant_id
            );

        $pesanan = $orders->map(function ($order) use ($ulasanList) {

            $items = $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'merchant_id' => $item->merchant_id,
                    'nama' => $item->nama_produk,
                    'nama_merchant' => $item->nama_merchant,
                    'jumlah' => (float) $item->jumlah,
                    'satuan' => $item->satuan,
                    'harga' => (float) $item->harga_satuan,
                    'subtotal' => (float) $item->subtotal,
                    'status_pengambilan' => $item->status_pengambilan,
                ];
            })->values();

            $total = (float) $order->total_harga;
            $pcs = $items->sum('jumlah');

            $merchants = $order->items
                ->groupBy('merchant_id')
                ->map(function ($merchantItems, $merchantId) use (
                    $order,
                    $ulasanList
                ) {
                    $ulasan = $ulasanList->get(
                        $order->id . '-' . $merchantId
                    );

                    $semuaSelesai = $merchantItems->isNotEmpty()
                        && $merchantItems->every(
                            fn ($item) =>
                                $item->status_pengambilan === 'selesai'
                        );

                    $bisaUlas = $order->status_pembayaran === 'paid'
                        && $order->status_pesanan !== 'dibatalkan'
                        && $semuaSelesai;

                    return [
                        'id' => (int) $merchantId,
                        'nama' => $merchantItems->first()->nama_merchant,
                        'bisa_ulasan' => $bisaUlas,
                        'sudah_diulas' => (bool) $ulasan,

                        'items' => $merchantItems->map(function ($item) {
                            return [
                                'nama' => $item->nama_produk,
                                'jumlah' => (float) $item->jumlah,
                                'satuan' => $item->satuan,
                                'harga' => (float) $item->harga_satuan,
                                'subtotal' => (float) $item->subtotal,
                            ];
                        })->values()->all(),
                    ];
                })->values()->all();

            $semuaItemSelesai = $items->isNotEmpty()
                && $items->every(
                    fn ($item) =>
                        $item['status_pengambilan'] === 'selesai'
                );

            if ($order->status_pesanan === 'dibatalkan') {
                $status = 'dibatalkan';
                $statusLabel = 'Dibatalkan';
            } elseif ($order->status_pembayaran === 'pending') {
                $status = 'menunggu_pembayaran';
                $statusLabel = 'Menunggu Pembayaran';
            } elseif ($order->status_pembayaran === 'failed') {
                $status = 'gagal';
                $statusLabel = 'Pembayaran Gagal';
            } elseif ($order->status_pembayaran === 'expired') {
                $status = 'kedaluwarsa';
                $statusLabel = 'Pembayaran Kedaluwarsa';
            } elseif ($order->status_pembayaran === 'refunded') {
                $status = 'dikembalikan';
                $statusLabel = 'Dana Dikembalikan';
            } elseif (
                $order->status_pembayaran === 'paid'
                && $semuaItemSelesai
            ) {
                $status = 'selesai';
                $statusLabel = 'Selesai';
            } else {
                $status = $order->status_pesanan;
                $statusLabel = ucfirst(
                    str_replace('_', ' ', $status)
                );
            }

            // Hanya produk paid dan selesai yang dihitung sebagai kontribusi.
            $kontribusiItems = $order->status_pembayaran === 'paid'
                && $order->status_pesanan !== 'dibatalkan'
                ? $items->filter(
                    fn ($item) =>
                        $item['status_pengambilan'] === 'selesai'
                )
                : collect();

            return [
                'id' => $order->id,
                'kode' => $order->kode_pesanan,
                'tanggal' => $order->created_at,
                'status' => $status,
                'status_label' => $statusLabel,
                'total' => $total,
                'pcs' => $pcs,
                'total_kontribusi' => $kontribusiItems->sum('subtotal'),
                'pcs_kontribusi' => $kontribusiItems->sum('jumlah'),
                'items' => $items->all(),
                'merchants' => $merchants,
            ];
        })->values();

        $aktif = $pesanan->filter(
            fn ($p) => $p['total_kontribusi'] > 0
        );

        $totalPcs = $aktif->sum('pcs_kontribusi');
        $totalNilai = $aktif->sum('total_kontribusi');

        $totalSelesai = $pesanan->filter(
            fn ($p) => $p['status'] === 'selesai'
        )->count();

        $levels = [
            [
                'batas' => 0,
                'nama' => 'Sahabat Pangan',
                'ikon' => 'bi-flower1',
            ],
            [
                'batas' => 10,
                'nama' => 'Penyelamat Pangan',
                'ikon' => 'bi-flower2',
            ],
            [
                'batas' => 25,
                'nama' => 'Pejuang Pangan',
                'ikon' => 'bi-flower3',
            ],
            [
                'batas' => 50,
                'nama' => 'Pahlawan Pangan',
                'ikon' => 'bi-tree-fill',
            ],
        ];

        $levelNow = $levels[0];
        $levelNext = null;

        foreach ($levels as $i => $level) {
            if ($totalPcs >= $level['batas']) {
                $levelNow = $level;
                $levelNext = $levels[$i + 1] ?? null;
            }
        }

        $progress = $levelNext
            ? min(100, round(
                (($totalPcs - $levelNow['batas'])
                    / ($levelNext['batas'] - $levelNow['batas']))
                * 100
            ))
            : 100;

        return view('dampak', [
            'pesanan' => $pesanan,
            'aktif' => $aktif,
            'totalPcs' => $totalPcs,
            'totalNilai' => $totalNilai,
            'totalSelesai' => $totalSelesai,
            'levels' => $levels,
            'levelNow' => $levelNow,
            'levelNext' => $levelNext,
            'progress' => $progress,
            'batasAwal' => 2,
            'tagUlasan' => $this->tagUlasan,
        ]);
    }

    public function storeUlasan(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer'],
            'merchant_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => [
                'required',
                'string',
                Rule::in($this->tagUlasan),
            ],
            'komentar' => ['nullable', 'string', 'max:500'],
            'fotos' => ['nullable', 'array', 'max:3'],
            'fotos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $order = Order::with('items')
            ->where('id', $validated['order_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (
            $order->status_pembayaran !== 'paid'
            || $order->status_pesanan === 'dibatalkan'
        ) {
            return response()->json([
                'message' => 'Pesanan ini belum memenuhi syarat untuk diulas.',
            ], 422);
        }

        $merchantItems = $order->items->where(
            'merchant_id',
            $validated['merchant_id']
        );

        if ($merchantItems->isEmpty()) {
            return response()->json([
                'message' => 'Merchant tidak ditemukan dalam pesanan ini.',
            ], 422);
        }

        if (!$merchantItems->every(
            fn ($item) => $item->status_pengambilan === 'selesai'
        )) {
            return response()->json([
                'message' => 'Ulasan hanya dapat diberikan setelah semua produk dari merchant ini selesai diambil.',
            ], 422);
        }

        $rating = (int) $validated['rating'];
        $paths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $order,
                $rating,
                $request,
                &$paths
            ) {
                $sudahAda = Ulasan::where('order_id', $order->id)
                    ->where('merchant_id', $validated['merchant_id'])
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAda) {
                    throw new \RuntimeException(
                        'Kamu sudah memberikan ulasan untuk merchant ini.'
                    );
                }

                $ulasan = Ulasan::create([
                    'order_id' => $order->id,
                    'merchant_id' => $validated['merchant_id'],
                    'user_id' => Auth::id(),
                    'rating' => $rating,
                    'kualitas' => $rating,
                    'kecepatan' => $rating,
                    'pelayanan' => $rating,
                    'komentar' => $validated['komentar'] ?? null,
                ]);

                foreach ($validated['tags'] ?? [] as $tag) {
                    DB::table('ulasan_tags')->insert([
                        'ulasan_id' => $ulasan->id,
                        'tag' => $tag,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                foreach ($request->file('fotos', []) as $foto) {
                    $path = $foto->store(
                        'ulasan/' . Auth::id(),
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Foto gagal disimpan.'
                        );
                    }

                    $paths[] = $path;

                    DB::table('ulasan_fotos')->insert([
                        'ulasan_id' => $ulasan->id,
                        'path' => $path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($paths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return response()->json([
                'message' => $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Ulasan gagal disimpan. Silakan coba lagi.',
            ], 500);
        }

        return response()->json([
            'message' => 'Terima kasih! Ulasan kamu berhasil disimpan.',
        ]);
    }
}
