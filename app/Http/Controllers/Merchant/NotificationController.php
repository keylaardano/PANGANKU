<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        $all = $r->user('merchant')->notifications()->latest()->get();
        $all->each(fn ($n) => $n->ikon = match($n->tipe) {
            'pesanan' => 'bi-bag','pembayaran' => 'bi-wallet2','produk' => 'bi-box-seam','timer' => 'bi-clock','kualitas' => 'bi-shield-check',default => 'bi-bell'
        });
        $hitung = $all->countBy('tipe')->all();
        $hitung['semua'] = $all->count();
        $hitung['stok'] = $hitung['produk'] ?? 0;
        $daftar = $r->input('tipe', 'semua') === 'semua' ? $all : $all->filter(fn ($n) => $r->input('tipe') === 'stok' ? $n->tipe === 'produk' : $n->tipe === $r->input('tipe'));
        return view('merchant.notifikasi', compact('daftar', 'hitung'));
    }

    public function read(Request $r)
    {
        $r->user('merchant')->notifications()->update(['dibaca' => 1]);
        return back()->with('status', 'Notifikasi ditandai dibaca.');
    }
}
