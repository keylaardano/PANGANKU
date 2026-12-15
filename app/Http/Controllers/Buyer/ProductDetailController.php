<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductDetailController extends Controller
{
    public function show($id)
    {
        $product = Product::with([
            'images',
            'merchant',
            'category',
        ])
            ->where('status', 'aktif')
        ->whereHas('merchant', fn ($q) => $q->where('toko_aktif', true))
            ->where('stok', '>', 0)
            ->findOrFail($id);

        return view('products.product-detail', compact('product'));
    }
}