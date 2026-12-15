<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function handle(Request $request, XenditService $xendit)
    {
        $callbackToken = config('services.xendit.webhook_token');
        $receivedToken = $request->header('x-callback-token');

        if (
            empty($callbackToken) ||
            empty($receivedToken) ||
            !hash_equals($callbackToken, $receivedToken)
        ) {
            Log::warning('Xendit webhook: token tidak valid.');

            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        $event = $request->input('event');
        $data = $request->input('data');

        if (
            empty($event) ||
            !is_array($data) ||
            empty($data['reference_id']) ||
            empty($data['payment_session_id'])
        ) {
            Log::warning('Xendit webhook: payload tidak valid.');

            return response()->json([
                'message' => 'Invalid webhook payload',
            ], 400);
        }

        if (!in_array($event, [
            'payment_session.completed',
            'payment_session.expired',
        ], true)) {
            return response()->json([
                'message' => 'Event ignored',
            ], 200);
        }

        $expectedStatus = $event === 'payment_session.completed'
            ? 'COMPLETED'
            : 'EXPIRED';

        if (($data['status'] ?? null) !== $expectedStatus) {
            return response()->json([
                'message' => 'Status mismatch',
            ], 200);
        }

        try {
            $order = Order::where(
                'kode_pesanan',
                $data['reference_id']
            )->first();

            if (!$order) {
                Log::warning('Xendit webhook: pesanan tidak ditemukan.');

                return response()->json([
                    'message' => 'Order not found',
                ], 200);
            }

            if (
                $order->xendit_payment_session_id !==
                $data['payment_session_id']
            ) {
                Log::warning('Xendit webhook: session ID tidak cocok.', [
                    'order_id' => $order->id,
                ]);

                return response()->json([
                    'message' => 'Payment Session mismatch',
                ], 200);
            }

            if ($event === 'payment_session.expired') {
                DB::transaction(function () use ($order) {
                    $lockedOrder = Order::whereKey($order->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedOrder->status_pembayaran === 'pending') {
                        \App\Services\StockReservation::release($lockedOrder);
                        $lockedOrder->items()->update(['status_pengambilan' => 'dibatalkan']);
                        $lockedOrder->forceFill([
                            'status_pembayaran' => 'expired',
                            'status_pesanan' => 'dibatalkan',
                        ])->save();
                    }
                });

                return response()->json([
                    'message' => 'Expiration processed',
                ], 200);
            }

            if (
                !isset($data['amount']) ||
                (int) $data['amount'] !== (int) round($order->total_harga) ||
                ($data['currency'] ?? null) !== 'IDR' ||
                ($data['session_type'] ?? null) !== 'PAY'
            ) {
                Log::warning('Xendit webhook: data pembayaran tidak cocok.', [
                    'order_id' => $order->id,
                ]);

                return response()->json([
                    'message' => 'Payment data mismatch',
                ], 200);
            }

            $paymentId = $data['payment_id'] ?? null;

            if (empty($paymentId)) {
                Log::warning('Xendit webhook: payment ID tidak tersedia.', [
                    'order_id' => $order->id,
                ]);

                return response()->json([
                    'message' => 'Payment ID unavailable',
                ], 200);
            }

            $payment = $xendit->getPayment($paymentId);

            if (
                ($payment['payment_id'] ?? null) !== $paymentId ||
                ($payment['reference_id'] ?? null) !== $order->kode_pesanan ||
                ($payment['currency'] ?? null) !== 'IDR' ||
                (int) ($payment['request_amount'] ?? 0) !==
                    (int) round($order->total_harga) ||
                ($payment['status'] ?? null) !== 'SUCCEEDED'
            ) {
                Log::warning('Xendit webhook: verifikasi pembayaran gagal.', [
                    'order_id' => $order->id,
                    'payment_id' => $paymentId,
                    'payment_status' => $payment['status'] ?? null,
                ]);

                return response()->json([
                    'message' => 'Payment verification failed',
                ], 200);
            }

            DB::transaction(function () use ($order, $paymentId) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status_pembayaran === 'paid') {
                    return;
                }

                if ($lockedOrder->status_pembayaran !== 'pending') {
                    throw new \RuntimeException('Pembayaran diterima setelah pesanan ditutup; perlu rekonsiliasi.');
                }
                $lockedOrder->forceFill([
                    'status_pembayaran' => 'paid',
                    'status_pesanan' => 'diproses',
                    'xendit_payment_id' => $paymentId,
                    'waktu_pembayaran' => now(),
                ])->save();
                foreach ($lockedOrder->items()->distinct()->pluck('merchant_id') as $merchantId) {
                    \App\Models\Notification::create([
                        'merchant_id' => $merchantId, 'judul' => 'Pembayaran berhasil',
                        'pesan' => 'Pesanan '.$lockedOrder->kode_pesanan.' telah dibayar.',
                        'tipe' => 'pembayaran', 'referensi_id' => $lockedOrder->id,
                        'referensi_tipe' => 'order', 'dibaca' => false,
                    ]);
                }
            });

            Log::info('Xendit webhook: pembayaran berhasil diverifikasi.', [
                'order_id' => $order->id,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'message' => 'Payment successfully verified',
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Xendit webhook error.', [
                'error' => $e->getMessage(),
                'reference_id' => $data['reference_id'] ?? null,
            ]);

            return response()->json([
                'message' => 'Webhook processing failed',
            ], 500);
        }
    }
}
