@php
    $points = $series['points'];
    $count = count($points);
    $peak = max(4, ...array_column($points, 'value'));
    $step = max(1, pow(10, floor(log10($peak / 4))));
    $max = ceil($peak / (4 * $step)) * 4 * $step;
    $x = fn ($i) => $sales ? $i * 100 / max(1, $count - 1) : ($i + .5) * 100 / max(1, $count);
    $y = fn ($v) => 100 - $v / $max * 100;
    $line = implode(' ', array_map(fn ($p, $i) => $x($i).','.$y($p['value']), $points, array_keys($points)));
@endphp
<div class="revenue-fallback" role="img" aria-label="Grafik pendapatan">
    <div class="rev-plot">
        <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            @for ($i = 0; $i <= 4; $i++)
                <line x1="0" x2="100" y1="{{ $i * 25 }}" y2="{{ $i * 25 }}" class="rev-grid" vector-effect="non-scaling-stroke" />
            @endfor
            @if ($sales && $count)
                <polygon points="0,100 {{ $line }} 100,100" class="rev-area" />
                <polyline points="{{ $line }}" class="rev-line" vector-effect="non-scaling-stroke" />
            @endif
        </svg>
        @for ($i = 0; $i <= 4; $i++)
            <span class="rev-axis" style="top:{{ $i * 25 }}%">{{ $rp($max * (4 - $i) / 4) }}</span>
        @endfor
        @foreach ($points as $i => $point)
            @if ($sales)
                <span class="rev-marker" style="left:{{ $x($i) }}%;top:{{ $y($point['value']) }}%" title="{{ $point['date'] }} · {{ $rp($point['value']) }}"></span>
            @else
                <span class="rev-column" style="left:{{ $x($i) }}%;height:{{ 100 - $y($point['value']) }}%" title="{{ $point['date'] }} · {{ $rp($point['value']) }}"></span>
            @endif
            @if (!$sales || $i % max(1, (int) ceil($count / 6)) === 0 || $i === $count - 1)
            <span class="rev-date" style="left:{{ $x($i) }}%">{{ $point['label'] }}</span>
            @endif
        @endforeach
    </div>
</div>
