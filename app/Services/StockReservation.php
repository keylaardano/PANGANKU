<?php
namespace App\Services;
use App\Models\Order;
use App\Models\Product;
class StockReservation
{
    // Caller must hold the order lock within a database transaction.
    public static function release(Order $order): void
    {
        if (!$order->stok_direservasi) return;
        foreach ($order->items()->orderBy('product_id')->get() as $item) {
            $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
            if (!$product) continue;
            $product->increment('stok', $item->jumlah);
            if ($product->status === 'habis') $product->update(['status' => 'aktif']);
        }
        $order->forceFill(['stok_direservasi' => false])->save();
    }
}
