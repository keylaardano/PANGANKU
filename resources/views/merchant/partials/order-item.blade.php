<div class="pk-order-item">
    @if ($it->foto)<img src="{{ route('merchant.photo', $it->foto) }}" alt="" loading="lazy" onerror="this.hidden=true">@else<span class="pk-order-photo"><i class="bi bi-box-seam"></i></span>@endif
    <div><strong>{{ $it->nama_produk }}</strong><small>{{ rtrim(rtrim(number_format((float) $it->jumlah, 2, '.', ''), '0'), '.') }} {{ $it->satuan }} × {{ $rp($it->harga) }}</small></div>
    <strong>{{ $rp($it->subtotal) }}</strong>
</div>
