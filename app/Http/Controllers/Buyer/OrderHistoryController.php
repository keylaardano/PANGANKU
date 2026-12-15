<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with([
                'items.product.images',
                'items.merchant',
            ])
            ->latest()
            ->paginate(15);

        $reviews = Review::where('user_id', $request->user()->id)
            ->whereIn('order_id', $orders->pluck('id'))
            ->get()
            ->keyBy(fn ($r) => $r->order_id . ':' . $r->merchant_id);

        return view('buyer.order-history', compact('orders', 'reviews'));
    }

    public function review(Request $request, $id, $merchant)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $id, $merchant, $data) {
            $order = Order::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            $items = $order->items()
                ->where('merchant_id', $merchant)
                ->lockForUpdate()
                ->get();

            abort_unless(
                $order->status_pembayaran === 'paid' &&
                $order->status_pesanan === 'selesai' &&
                $items->contains('status_pengambilan', 'selesai') &&
                $items->every(fn ($i) => in_array(
                    $i->status_pengambilan,
                    ['selesai', 'dibatalkan'],
                    true
                )),
                422,
                'Pesanan belum selesai.'
            );

            abort_if(
                Review::where('order_id', $id)
                    ->where('merchant_id', $merchant)
                    ->where('user_id', $request->user()->id)
                    ->exists(),
                409,
                'Ulasan sudah diberikan.'
            );

            Review::create($data + [
                'order_id' => $order->id,
                'merchant_id' => $merchant,
                'user_id' => $request->user()->id,
                'dibalas' => 0,
                'kualitas' => $data['rating'],
                'kecepatan' => $data['rating'],
                'pelayanan' => $data['rating'],
            ]);
        });

        return response()->json([
            'message' => 'Terima kasih, ulasan berhasil dikirim.',
        ]);
    }
}
