<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderSuccessController extends Controller
{
    public function show($id)
    {
        $order = Order::with([
            'items.product',
            'items.merchant',
        ])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('order-success', compact('order'));
    }
}
