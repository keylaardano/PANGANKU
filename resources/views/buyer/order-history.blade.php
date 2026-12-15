
@extends('layouts.app')

@section('title', 'Riwayat Pesanan | PANGANKU')

@section('content')

<style>
    .history-wrapper {
        max-width: 960px;
        margin: auto;
        color: #174d40;
    }

    .history-card {
        border: 1px solid #e4eee8;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 15px rgba(23, 77, 64, .06);
    }

    .history-header {
        background: linear-gradient(120deg, #edf7ef, #f7fbf7);
        padding: 16px 20px;
        border-bottom: 1px solid #e4eee8;
    }

    .history-body {
        padding: 20px;
    }

    .merchant-box {
        border: 1px solid #e3eee6;
        border-radius: 14px;
        padding: 15px;
        margin-top: 16px;
        background: #fcfefc;
    }

    .merchant-name {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #24533d;
    }

    .history-product {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 11px 0;
        border-bottom: 1px solid #edf2ee;
    }

    .history-product:last-child {
        border-bottom: none;
    }

    .history-product img {
        width: 76px;
        height: 76px;
        object-fit: cover;
        border-radius: 11px;
        background: #edf3ee;
        flex-shrink: 0;
    }

    .product-placeholder {
        width: 76px;
        height: 76px;
        border-radius: 11px;
        background: #edf3ee;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8aa697;
        flex-shrink: 0;
        font-size: 25px;
    }

    .product-info {
        flex: 1;
        min-width: 0;
    }

    .product-name {
        font-weight: 650;
        font-size: 14px;
        color: #244d3c;
        margin-bottom: 4px;
    }

    .product-detail {
        font-size: 12px;
        color: #788b7f;
    }

    .product-price {
        font-size: 14px;
        font-weight: 700;
        color: #25845a;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-paid {
        background: #e2f5e9;
        color: #21804c;
    }

    .status-unpaid {
        background: #fff2d8;
        color: #a56b0a;
    }

    .status-expired {
        background: #fde8e8;
        color: #bd4242;
    }

    .status-other {
        background: #edf1ef;
        color: #63756a;
    }

    .history-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e8eee9;
        margin-top: 15px;
        padding-top: 15px;
        font-size: 14px;
    }

    .history-total strong {
        color: #25845a;
        font-size: 18px;
    }

    .review-button {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .empty-history {
        background: #f7fbf7;
        border-radius: 18px;
        padding: 45px 20px;
    }

    @media(max-width: 576px) {
        .history-body {
            padding: 14px;
        }

        .history-product img,
        .history-product .product-placeholder {
            width: 65px;
            height: 65px;
        }

        .product-price {
            font-size: 12px;
        }

        .history-header {
            padding: 14px;
        }
    }
</style>

<div class="container py-4 history-wrapper">

    <h1 class="h3 fw-bold mb-2">Riwayat Pesanan</h1>

    <p class="text-muted small mb-4">
        Lihat daftar pesanan dan status transaksi kamu.
    </p>

    @forelse ($orders as $order)

        @php
            $statusPembayaran = $order->status_pembayaran ?? 'pending';

            $statusPembayaranLabel = match ($statusPembayaran) {
                'paid' => 'Sudah Dibayar',
                'expired' => 'Kedaluwarsa',
                'pending', 'unpaid' => 'Belum Dibayar',
                default => ucfirst(str_replace('_', ' ', $statusPembayaran)),
            };

            $statusPembayaranClass = match ($statusPembayaran) {
                'paid' => 'status-paid',
                'expired' => 'status-expired',
                'pending', 'unpaid' => 'status-unpaid',
                default => 'status-other',
            };

            $statusPesananLabel = ucfirst(
                str_replace('_', ' ', $order->status_pesanan ?? '-')
            );
        @endphp

        <article class="history-card mb-4">

            {{-- HEADER PESANAN --}}
            <header class="history-header">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                    <div>
                        <div class="fw-bold mb-1">
                            {{ $order->kode_pesanan }}
                        </div>

                        <small class="text-muted">
                            {{ $order->created_at?->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <div class="d-flex flex-column align-items-start align-items-sm-end gap-2">

                        <span class="status-badge {{ $statusPembayaranClass }}">
                            {{ $statusPembayaranLabel }}
                        </span>

                        <span class="small text-muted">
                            Pesanan: {{ $statusPesananLabel }}
                        </span>

                    </div>

                </div>

            </header>

            {{-- BODY PESANAN --}}
            <div class="history-body">

                @foreach ($order->items->groupBy('merchant_id') as $merchant => $items)

                    @php
                        $firstItem = $items->first();

                        $merchantName = $firstItem->nama_merchant
                            ?: $firstItem->merchant?->nama_merchant
                            ?: 'Penjual';

                        $sudahDiulas = $reviews->has(
                            $order->id . ':' . $merchant
                        );

                        $bisaUlasan =
                            $order->status_pembayaran === 'paid' &&
                            $order->status_pesanan === 'selesai' &&
                            $items->contains('status_pengambilan', 'selesai') &&
                            $items->every(fn ($i) => in_array(
                                $i->status_pengambilan,
                                ['selesai', 'dibatalkan'],
                                true
                            ));
                    @endphp

                    <section class="merchant-box">

                        <h2 class="merchant-name">
                            <i class="bi bi-shop me-1"></i>
                            {{ $merchantName }}
                        </h2>

                        {{-- DAFTAR PRODUK --}}
                        @foreach ($items as $item)

                            @php
                                $fotoProduk = $item->product?->images
                                    ?->firstWhere('sudut_foto', 'atas')
                                    ?? $item->product?->images?->first();

                                $urlGambar = $fotoProduk
                                    ? route('buyer.katalog.foto', $fotoProduk->id)
                                    : null;
                            @endphp

                            <div class="history-product">

                                @if ($urlGambar)

                                    <img
                                        src="{{ $urlGambar }}"
                                        alt="{{ $item->nama_produk }}"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div
                                        class="product-placeholder"
                                        style="display:none"
                                    >
                                        <i class="bi bi-image"></i>
                                    </div>

                                @else

                                    <div class="product-placeholder">
                                        <i class="bi bi-image"></i>
                                    </div>

                                @endif

                                <div class="product-info">

                                    <div class="product-name">
                                        {{ $item->nama_produk }}
                                    </div>

                                    <div class="product-detail">
                                        {{ (float) $item->jumlah }}
                                        {{ $item->satuan }}
                                    </div>

                                    @if ($item->grade)
                                        <div class="product-detail">
                                            Grade {{ $item->grade }}
                                        </div>
                                    @endif

                                </div>

                                <div class="product-price">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>

                            </div>

                        @endforeach

                        {{-- ULASAN --}}
                        @if ($sudahDiulas)

                            <p class="text-success small fw-semibold mt-3 mb-0">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Ulasan sudah diberikan ·
                                {{ $reviews->get($order->id . ':' . $merchant)->rating }}/5
                            </p>

                        @elseif ($bisaUlasan)

                            <details class="mt-3">

                                <summary class="btn btn-outline-success review-button">
                                    <i class="bi bi-star me-1"></i>
                                    Beri Ulasan
                                </summary>

                                <form
                                    data-review
                                    action="{{ route('buyer.pesanan.review', [$order->id, $merchant]) }}"
                                    method="post"
                                    class="mt-3"
                                >

                                    @csrf

                                    <fieldset>

                                        <legend class="h6">
                                            Rating toko dan produk
                                        </legend>

                                        <div class="d-flex flex-wrap gap-3 mb-3">

                                            @foreach (range(1, 5) as $star)

                                                <label>
                                                    <input
                                                        type="radio"
                                                        name="rating"
                                                        value="{{ $star }}"
                                                        required
                                                    >

                                                    {{ $star }}

                                                    <span style="color:#d6a817">
                                                        ★
                                                    </span>
                                                </label>

                                            @endforeach

                                        </div>

                                    </fieldset>

                                    <label class="form-label">
                                        Komentar (opsional)
                                    </label>

                                    <textarea
                                        name="komentar"
                                        class="form-control mb-3"
                                        maxlength="1000"
                                        rows="3"
                                        placeholder="Bagikan pengalaman kamu..."
                                    ></textarea>

                                    <button class="btn btn-success" type="submit">
                                        Kirim Ulasan
                                    </button>

                                    <p
                                        data-review-message
                                        role="status"
                                        class="mt-2 mb-0"
                                    ></p>

                                </form>

                            </details>

                        @endif

                    </section>

                @endforeach

                {{-- TOTAL PESANAN --}}
                <div class="history-total">

                    <span>Total Pesanan</span>

                    <strong>
                        Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                    </strong>

                </div>

                {{-- INFORMASI PEMBAYARAN --}}
                @if (in_array($statusPembayaran, ['pending', 'unpaid']))

                    <div class="mt-3 p-3 rounded-3"
                        style="background:#fff8e9;color:#956b19">

                        <small>
                            <i class="bi bi-info-circle me-1"></i>
                            Pesanan ini belum dibayar. Selesaikan pembayaran
                            sesuai instruksi transaksi kamu.
                        </small>

                    </div>

                @elseif ($statusPembayaran === 'expired')

                    <div class="mt-3 p-3 rounded-3"
                        style="background:#fff0f0;color:#a94343">

                        <small>
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Batas waktu pembayaran telah berakhir.
                        </small>

                    </div>

                @endif

            </div>

        </article>

    @empty

        <div class="empty-history text-center">

            <div class="mb-3" style="font-size:45px;color:#a9c7b4">
                <i class="bi bi-bag"></i>
            </div>

            <h5 class="fw-bold">Belum Ada Pesanan</h5>

            <p class="text-muted small mb-0">
                Pesanan kamu akan muncul di halaman ini.
            </p>

        </div>

    @endforelse

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

</div>

@endsection

@push('scripts')
<script type="module">
{!! file_get_contents(resource_path('js/order-history.js')) !!}
</script>
@endpush
