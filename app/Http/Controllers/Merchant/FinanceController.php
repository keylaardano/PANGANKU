<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class FinanceController extends Controller
{
    public function index(Request $r)
    {
        $items = $r->user('merchant')->orderItems()->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid'))->where('status_pengambilan', '!=', 'dibatalkan')->with('order')->get();
        $ledger = $items->groupBy('order_id')->map(fn ($g) => (object) ['jenis' => 'masuk', 'keterangan' => $g->first()->order->kode_pesanan, 'tanggal' => $g->first()->order->waktu_pembayaran, 'jumlah' => $g->sum('subtotal')])->sortByDesc('tanggal');
        $total = $ledger->sum('jumlah');
        $pendapatan30 = $ledger->filter(fn ($x) => $x->tanggal && $x->tanggal >= now()->subDays(30))->sum('jumlah');
        $totalBulanIni = $ledger->filter(fn ($x) => $x->tanggal && $x->tanggal >= now()->startOfMonth())->sum('jumlah');
        $merchant = $r->user('merchant');
        
        $pencairan = DB::table('merchant_demo_withdrawals')->where('merchant_id', $merchant->id)->latest('id')->get();
        $danaKeluar = $pencairan->sum('amount');
        $saldo = max(0, floor($this->eligible($merchant)->sum('subtotal') - $danaKeluar));
        $keluar = $pencairan->map(fn ($x) => (object) ['jenis' => 'keluar', 'keterangan' => 'Penarikan #'.$x->id.' — tercatat', 'tanggal' => \Illuminate\Support\Carbon::parse($x->created_at), 'jumlah' => $x->amount]);
        $riwayat = $ledger->concat($keluar)->sortByDesc('tanggal');
        if (in_array($r->input('jenis'), ['masuk', 'keluar'], true)) {
            $riwayat = $riwayat->where('jenis', $r->input('jenis'));
        }
        return view('merchant.keuangan', ['revenueCharts' => \App\Services\MerchantRevenue::charts($r->user('merchant')), 'saldo' => $saldo, 'pencairan' => $pencairan, 'pendapatanSelesai' => $items->where('status_pengambilan', 'selesai')->sum('subtotal'), 'danaTertahan' => $items->whereIn('status_pengambilan', ['menunggu', 'siap_diambil'])->sum('subtotal'), 'pendapatan30' => $pendapatan30, 'totalBulanIni' => $totalBulanIni, 'totalPesanan' => $ledger->count(), 'selesai' => $items->groupBy('order_id')->filter(fn ($g) => $g->every(fn ($i) => $i->status_pengambilan === 'selesai'))->count(), 'rata' => $ledger->count() ? $total / $ledger->count() : 0, 'ledger' => $riwayat, 'danaKeluar' => $danaKeluar]);
    }

    private function eligible(Merchant $merchant)
    {
        return $merchant->orderItems()->where('status_pengambilan', 'selesai')
            ->whereHas('order', fn ($q) => $q->where('status_pembayaran', 'paid'));
    }

    public function withdraw(Request $r)
    {
        $data = $r->validate([
            'nominal' => 'required|integer|min:1|max:999999999999999',
            'bank' => 'required|in:BCA,BRI,BNI,Mandiri,BSI',
            'rekening' => 'required|regex:/^[0-9]{6,24}$/',
            'pemilik' => 'required|string|max:100',
        ]);
        $merchant = $r->user('merchant');
        return DB::transaction(function () use ($merchant, $data) {
            Merchant::whereKey($merchant->id)->lockForUpdate()->firstOrFail();
            $items = $this->eligible($merchant)->lockForUpdate()->get();
            $out = DB::table('merchant_demo_withdrawals')->where('merchant_id', $merchant->id)->sum('amount');
            $saldo = max(0, floor($items->sum('subtotal') - $out));
            $amount = (int) $data['nominal'];
            if ($amount > $saldo) {
                return response()->json(['message' => 'Nominal melebihi saldo tersedia.'], 422);
            }
            $id = DB::table('merchant_demo_withdrawals')->insertGetId([
                'merchant_id' => $merchant->id, 'amount' => $amount,
                'bank' => $data['bank'], 'account_last4' => substr($data['rekening'], -4),
                'created_at' => now(),
            ]);
            return response()->json(['id' => $id, 'amount' => $amount, 'bank' => $data['bank'], 'last4' => substr($data['rekening'], -4), 'date' => now()->format('d/m/Y H:i'), 'saldo' => $saldo - $amount, 'danaKeluar' => DB::table('merchant_demo_withdrawals')->where('merchant_id', $merchant->id)->sum('amount'), 'message' => 'Penarikan tercatat.']);
        });
    }
}
