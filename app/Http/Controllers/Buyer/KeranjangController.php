<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    private function getCart()
    {
        return Cart::firstOrCreate([
            'user_id' => auth('web')->id(),
        ]);
    }

    public function index()
    {
        $cart = $this->getCart();

        $cartItems = $cart->items()
            ->with(['product.images', 'product.merchant'])
            ->latest()
            ->get();

        return view('keranjang', compact('cartItems'));
    }

    public function store(Request $request, $productId)
    {
        $validated = $request->validate([
            'jumlah' => ['nullable', 'numeric', 'gt:0'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
        ]);

        $jumlah = (float) (
            $validated['jumlah']
            ?? $validated['quantity']
            ?? 1
        );

        $product = Product::where('id', $productId)
            ->where('status', 'aktif')
        ->whereHas('merchant', fn ($q) => $q->where('toko_aktif', true))
            ->firstOrFail();

        if ((float) $product->stok <= 0) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $cart = $this->getCart();

        $result = DB::transaction(function () use ($cart, $product, $jumlah) {
            $cartItem = $cart->items()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $jumlahLama = (float) ($cartItem->jumlah ?? 0);
            $jumlahBaru = $jumlahLama + $jumlah;

            if ($jumlahBaru > (float) $product->stok) {
                return false;
            }

            if ($cartItem) {
                $cartItem->update([
                    'jumlah' => $jumlahBaru,
                ]);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'jumlah' => $jumlah,
                ]);
            }

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Jumlah pembelian melebihi stok yang tersedia.'
            );
        }

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ]);

        $cart = $this->getCart();

        $cartItem = $cart->items()
            ->with('product')
            ->whereKey($id)
            ->firstOrFail();

        $product = $cartItem->product;

        if (!$product || $product->status !== 'aktif') {
            return back()->with(
                'error',
                'Produk sudah tidak tersedia.'
            );
        }

        if ((float) $validated['jumlah'] > (float) $product->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia.'
            );
        }

        $cartItem->update([
            'jumlah' => $validated['jumlah'],
        ]);

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $cart = $this->getCart();

        $cartItem = $cart->items()
            ->whereKey($id)
            ->firstOrFail();

        $cartItem->delete();

        return redirect()
            ->route('keranjang.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
