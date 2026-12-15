<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PaymentStatusController extends Controller
{
    public function check($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status_pembayaran === 'paid') {
            return response()->json([
                'success' => true,
                'status' => 'paid',
                'message' => 'Pembayaran berhasil.',
            ]);
        }

        if ($order->status_pembayaran === 'expired') {
            return response()->json([
                'success' => true,
                'status' => 'expired',
                'message' => 'Pembayaran kedaluwarsa.',
            ]);
        }

        return response()->json([
            'success' => true,
            'status' => 'pending',
            'message' => 'Menunggu pembayaran.',
        ]);
    }
}
