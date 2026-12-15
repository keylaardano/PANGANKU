<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $items = $r->user('merchant')->orderItems()->with(['order.buyer', 'product.images'])->latest()->get();
        $all = $items->groupBy('order_id')->map(function ($g) {
            $o = $g->first()->order;
            $states = $g->pluck('status_pengambilan');
            $s = $states->every(fn ($x) => $x === 'dibatalkan') ? 'dibatalkan' : ($states->every(fn ($x) => in_array($x, ['selesai', 'dibatalkan'])) ? 'selesai' : ($o->status_pembayaran === 'paid' ? ($states->every(fn ($x) => in_array($x, ['siap_diambil', 'selesai', 'dibatalkan'], true)) ? 'siap_diambil' : 'diproses') : 'pending'));
            return (object) ['id' => $o->id, 'kode' => $o->kode_pesanan, 'dibuat_pada' => $o->created_at, 'created_at' => $o->created_at, 'status' => $s, 'label_status' => match($s) {
                'siap_diambil' => 'Siap Diambil','pending' => 'Menunggu Pembayaran',default => ucfirst($s)
            }, 'pembeli' => $o->buyer?->nama, 'telepon' => $o->buyer?->no_hp, 'item' => $g->map(fn ($i) => (object) ['id' => $i->id, 'nama_produk' => $i->nama_produk, 'jumlah' => $i->jumlah, 'harga' => $i->harga_satuan, 'status' => $i->status_pengambilan, 'foto' => $i->product?->images->first()?->id, 'subtotal' => $i->subtotal, 'satuan' => $i->satuan]), 'tanggal_pickup' => $o->tanggal_pickup, 'jam_pickup' => $o->jam_pickup, 'metode_bayar' => $o->metode_pembayaran, 'total' => $g->sum('subtotal'), 'paid' => $o->status_pembayaran === 'paid'];
        });
        $hitung = $all->countBy('status')->all();
        $hitung['semua'] = $all->count();
        $pesanan = $all->filter(fn ($p) => ($r->input('status', 'semua') === 'semua' || $p->status === $r->input('status')) && str_contains(mb_strtolower($p->kode.' '.$p->pembeli), mb_strtolower($r->input('cari', ''))));
        return view('merchant.pesanan', compact('pesanan', 'hitung'));
    }

    public function update(Request $r, $id)
    {
        $v = $r->validate(['status_pengambilan' => 'required|in:siap_diambil,selesai']);
        DB::transaction(function () use ($r, $id, $v) {
            $candidate = $r->user('merchant')->orderItems()->findOrFail($id);
            $order = Order::query()->lockForUpdate()->findOrFail($candidate->order_id);
            $i = $r->user('merchant')->orderItems()->lockForUpdate()->findOrFail($id);
            abort_unless($i->order()->where('status_pembayaran', 'paid')->exists(), 422);
            abort_unless(($i->status_pengambilan === 'menunggu' && $v['status_pengambilan'] === 'siap_diambil') || ($i->status_pengambilan === 'siap_diambil' && $v['status_pengambilan'] === 'selesai'), 422);
            $i->update($v);
            $states = $order->items()->lockForUpdate()->pluck('status_pengambilan');
            $status = $states->every(fn ($x) => $x === 'dibatalkan') ? 'dibatalkan' : ($states->every(fn ($x) => in_array($x, ['selesai', 'dibatalkan'], true)) ? 'selesai' : ($states->every(fn ($x) => in_array($x, ['siap_diambil', 'selesai', 'dibatalkan'], true)) ? 'siap_diambil' : 'diproses'));
            $order->update(['status_pesanan' => $status]);
        });
        return back()->with('status','Status pengambilan diperbarui.');
    }
}
