<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function prepare(Request $request, XenditService $xendit)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'integer'],
        ]);

        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        $selectedIds = CartItem::where('cart_id', $cart->id)
            ->whereIn('id', $validated['items'])
            ->pluck('id')
            ->toArray();

        if (empty($selectedIds)) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Pilih minimal satu produk.');
        }

        session(['checkout_items' => $selectedIds]);

        return $this->createOrder($cart, $selectedIds, $xendit);
    }

    public function index()
    {
        return redirect()->route('keranjang.index');
    }

    public function store(Request $request, XenditService $xendit)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        $selectedIds = session('checkout_items', []);

        if (empty($selectedIds)) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Produk checkout tidak ditemukan.');
        }

        return $this->createOrder($cart, $selectedIds, $xendit);
    }

    private function createOrder(
        Cart $cart,
        array $selectedIds,
        XenditService $xendit
    ) {
        $order = null;

        try {
            $items = CartItem::with(['product.merchant'])
                ->where('cart_id', $cart->id)
                ->whereIn('id', $selectedIds)
                ->get();

            if ($items->isEmpty()) {
                throw new RuntimeException(
                    'Produk checkout tidak ditemukan.'
                );
            }

            $totalHarga = 0;
            $totalItem = 0;

            foreach ($items as $item) {
                if (!$item->product || !$item->product->merchant) {
                    throw new RuntimeException(
                        'Data produk atau toko tidak ditemukan.'
                    );
                }

                $product = $item->product;
                if (!$product->merchant->toko_aktif || $product->status !== 'aktif') {
                    throw new RuntimeException('Produk atau toko tidak aktif.');
                }
                $jumlah = (float) $item->jumlah;
                $harga = (float) $product->harga_jual;

                if ($jumlah <= 0) {
                    throw new RuntimeException(
                        'Jumlah produk ' . $product->nama_produk .
                        ' tidak valid.'
                    );
                }

                if ($harga <= 0) {
                    throw new RuntimeException(
                        'Harga produk ' . $product->nama_produk .
                        ' tidak valid.'
                    );
                }

                if ($jumlah > (float) $product->stok) {
                    throw new RuntimeException(
                        'Stok produk ' . $product->nama_produk .
                        ' tidak mencukupi.'
                    );
                }

                $totalHarga += $harga * $jumlah;
                $totalItem += $jumlah;
            }

            $totalPembayaran = (int) round($totalHarga);

            if ($totalPembayaran <= 0) {
                throw new RuntimeException(
                    'Total pembayaran tidak valid.'
                );
            }

            $order = DB::transaction(function () use (
                $items,
                $totalPembayaran,
                $totalItem
            ) {
                $newOrder = Order::create([
                    'user_id' => Auth::id(),
                    'kode_pesanan' => 'PGK-' . strtoupper(Str::random(10)),
                    'total_harga' => $totalPembayaran,
                    'total_item' => $totalItem,
                    'tanggal_pickup' => now()->addDay()->toDateString(),
                    'jam_pickup' => '10:00:00',
                    'status_pesanan' => 'menunggu_pembayaran',
                    'status_pembayaran' => 'pending',
                    'stok_direservasi' => true,
                ]);

                foreach ($items->sortBy('product_id') as $item) {
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                    $merchant = $product->merchant;

                    $harga = (float) $product->harga_jual;
                    $jumlah = (float) $item->jumlah;
                    $subtotal = $harga * $jumlah;
                    if (!$merchant || !$merchant->toko_aktif || $product->status !== 'aktif' || $jumlah > (float) $product->stok || $harga !== (float) $item->product->harga_jual) {
                        throw new RuntimeException('Stok, harga, atau status produk berubah. Silakan ulangi checkout.');
                    }
                    $product->decrement('stok', $jumlah);
                    if ((float) $product->stok <= 0) $product->update(['status' => 'habis']);

                    if (empty($merchant->nama_merchant)) {
                        throw new RuntimeException(
                            'Nama toko tidak ditemukan untuk produk ' .
                            $product->nama_produk
                        );
                    }

                    if (empty($merchant->alamat_lengkap)) {
                        throw new RuntimeException(
                            'Alamat pickup tidak ditemukan untuk toko ' .
                            $merchant->nama_merchant
                        );
                    }

                    if (empty($product->satuan)) {
                        throw new RuntimeException(
                            'Satuan produk tidak ditemukan untuk produk ' .
                            $product->nama_produk
                        );
                    }

                    OrderItem::create([
                        'order_id' => $newOrder->id,
                        'product_id' => $product->id,
                        'merchant_id' => $merchant->id,
                        'nama_produk' => $product->nama_produk,
                        'grade' => $product->grade,
                        'jumlah' => $jumlah,
                        'satuan' => $product->satuan,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotal,
                        'nama_merchant' => $merchant->nama_merchant,
                        'kota_pickup' => $merchant->kota,
                        'alamat_pickup' => $merchant->alamat_lengkap,
                        'google_place_id' => $merchant->google_place_id,
                        'latitude' => $merchant->latitude,
                        'longitude' => $merchant->longitude,
                        'status_pengambilan' => 'menunggu',
                    ]);
                }

                return $newOrder;
            });

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Data pembeli tidak ditemukan.'
                );
            }

            $namaPembeli = trim((string) ($user->nama ?? ''));

            if ($namaPembeli === '') {
                $namaPembeli = 'Pembeli PANGANKU';
            }

            $emailPembeli = trim((string) ($user->email ?? ''));

            if ($emailPembeli === '') {
                throw new RuntimeException(
                    'Email pembeli tidak ditemukan.'
                );
            }

            $session = $xendit->createPaymentSession([
                'reference_id' => $order->kode_pesanan,
                'session_type' => 'PAY',
                'mode' => 'PAYMENT_LINK',
                'amount' => $totalPembayaran,
                'currency' => 'IDR',
                'country' => 'ID',
                'customer' => [
                    'reference_id' => 'CUSTOMER-' . $order->kode_pesanan,
                    'type' => 'INDIVIDUAL',
                    'individual_detail' => [
                        'given_names' => (string) $namaPembeli,
                    ],
                    'email' => $emailPembeli,
                ],
            ]);

            if (
                empty($session['payment_session_id']) ||
                empty($session['payment_link_url'])
            ) {
                throw new RuntimeException(
                    'Payment Session Xendit gagal dibuat.'
                );
            }

            DB::transaction(function () use ($order, $session) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder->update([
                    'xendit_payment_session_id' =>
                        $session['payment_session_id'],
                ]);
            });

            CartItem::where('cart_id', $cart->id)
                ->whereIn('id', $selectedIds)
                ->delete();

            session()->forget('checkout_items');

            return redirect()->away(
                $session['payment_link_url']
            );

        } catch (Throwable $e) {
            Log::error('Checkout gagal', [
                'message' => $e->getMessage(),
                'order_id' => $order?->id,
            ]);

            if (
                $order &&
                !$order->fresh()?->xendit_payment_session_id
            ) {
                DB::transaction(function () use ($order) {
                    \App\Services\StockReservation::release(Order::whereKey($order->id)->lockForUpdate()->firstOrFail());
                    OrderItem::where('order_id', $order->id)->delete();
                    Order::whereKey($order->id)->delete();
                });
            }

            return redirect()->route('keranjang.index')
                ->with(
                    'error',
                    'Pesanan gagal dibuat: ' . $e->getMessage()
                );
        }
    }
}
