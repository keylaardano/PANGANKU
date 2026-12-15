<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $m = $r->user('merchant');
        $items = $m->orderItems();
        $paid = $m->orderItems()->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid')->where('waktu_pembayaran', '>=', now()->subDays(7)))->where('status_pengambilan', '!=', 'dibatalkan');
        $terlaris = $m->orderItems()
            ->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid'))
            ->where('status_pengambilan', '!=', 'dibatalkan')
            ->whereNotNull('product_id')
            ->select('product_id')
            ->selectRaw('MAX(nama_produk) as nama, SUM(jumlah) as terjual')
            ->groupBy('product_id')
            ->havingRaw('SUM(jumlah) > 0')
            ->orderByDesc('terjual')
            ->orderBy('product_id')
            ->limit(3)
            ->get()
            ->each(function ($item) {
                $item->terjual = (float) $item->terjual;
            });

        $completed = $m->orderItems()->where('status_pengambilan', 'selesai')
            ->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid')->where('status_pesanan', '!=', 'dibatalkan'));
        $berat = (float) (clone $completed)->selectRaw("COALESCE(SUM(CASE WHEN LOWER(TRIM(satuan)) IN ('kg','kilogram') THEN jumlah WHEN LOWER(TRIM(satuan)) IN ('g','gram') THEN jumlah / 1000 ELSE 0 END),0) AS berat")->value('berat');
        $rating = $m->reviews()->avg('rating');
        $impact = ['berat' => $berat, 'co2' => $berat * 2.5,
            'skor' => $rating === null ? null : round($rating * 20),
            'siapDiselamatkan' => $m->products()->where('status', 'aktif')->where('stok', '>', 0)->count()];
        return view('merchant.beranda', $impact + ['terlaris' => $terlaris, 'revenueCharts' => \App\Services\MerchantRevenue::charts($r->user('merchant')), 'toko' => (object) ['nama' => $m->nama_merchant, 'pemilik' => $m->nama_pemilik ?? null, 'alamat' => $m->alamat_lengkap ?? null, 'kategori' => $m->kategori_toko ?? null, 'email' => $m->email, 'telepon' => $m->no_hp, 'jam_buka' => $m->jam_buka ?? null, 'kota' => $m->kota, 'deskripsi' => $m->deskripsi, 'aktif' => $m->toko_aktif ?? false], 'pendapatan7' => $paid->sum('subtotal'), 'perluDiproses' => $m->orderItems()->where('status_pengambilan', 'menunggu')->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid'))->distinct()->count('order_id'), 'pesananMasuk' => $items->distinct()->count('order_id'), 'produkAktif' => $m->products()->where('status', 'aktif')->count(), 'stokTipis' => $m->products()->where('status', 'aktif')->where('stok', '>', 0)->where('stok', '<=', 5)->count(), 'jumlahUlasan' => $m->reviews()->count(), 'rating' => $m->reviews()->avg('rating'), 'ratingProduk' => $m->reviews()->avg('kualitas'), 'ratingKecepatan' => $m->reviews()->avg('kecepatan'), 'ratingPelayanan' => $m->reviews()->avg('pelayanan'), 'ulasanBaru' => $m->reviews()->where('dibalas', 0)->count(), 'selesai' => $m->orderItems()->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid'))->select('order_id')->groupBy('order_id')->havingRaw("SUM(CASE WHEN status_pengambilan = 'selesai' THEN 1 ELSE 0 END) > 0 AND SUM(CASE WHEN status_pengambilan NOT IN ('selesai','dibatalkan') OR status_pengambilan IS NULL THEN 1 ELSE 0 END) = 0")->get()->count()]);
    }
}
