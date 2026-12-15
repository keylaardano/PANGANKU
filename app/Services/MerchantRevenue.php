<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class MerchantRevenue
{
    public static function charts($merchant): array
    {
        $today = CarbonImmutable::today('Asia/Jakarta');
        $end = $today->addDay();
        $start = $today->subDays(179)->min($today->startOfMonth()->subMonths(5));
        $rows = $merchant->orderItems()->where('status_pengambilan', '!=', 'dibatalkan')
            ->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid')
                ->where('waktu_pembayaran', '>=', $start->utc())
                ->where('waktu_pembayaran', '<', $end->utc()))
            ->with('order')->get();
        $daily = [];
        foreach ($rows as $item) {
            $key = $item->order->waktu_pembayaran->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d');
            $daily[$key] = ($daily[$key] ?? 0) + (float) $item->subtotal;
        }
        $sum = function ($from, $until) use ($daily) {
            $total = 0;
            for ($day = $from; $day->lt($until); $day = $day->addDay()) {
                $total += $daily[$day->format('Y-m-d')] ?? 0;
            }
            return $total;
        };
        $periods = [];
        foreach ([7, 30, 90] as $days) {
            $from = $end->subDays($days);
            $points = [];
            for ($day = $from; $day->lt($end); $day = $day->addDay()) {
                $points[] = ['label' => $day->format('d/m'), 'date' => $day->format('Y-m-d'), 'value' => $daily[$day->format('Y-m-d')] ?? 0];
            }
            $total = $sum($from, $end);
            $previous = $sum($from->subDays($days), $from);
            $periods[$days] = ['points' => $points, 'total' => $total, 'change' => $previous > 0 ? ($total - $previous) / $previous * 100 : null];
        }
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = $today->startOfMonth()->subMonths($i);
            $months[] = ['label' => $month->locale('id')->translatedFormat('M'), 'date' => $month->locale('id')->translatedFormat('F Y'), 'value' => $sum($month, $month->addMonth())];
        }
        return ['periods' => $periods, 'monthly' => ['points' => $months, 'total' => array_sum(array_column($months, 'value'))]];
    }
}
