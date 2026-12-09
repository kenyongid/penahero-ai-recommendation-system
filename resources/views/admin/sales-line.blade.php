@php
    $linePoints = collect($values)->values()->map(fn ($value, $index) => [
        count($values) === 1 ? 150 : 8 + 284 * $index / max(1, count($values) - 1),
        68 - 56 * $value / max(1, $peak),
    ]);
@endphp
<svg class="sales-line" viewBox="0 0 300 76" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <path class="sales-line-grid" d="M8 12H292 M8 40H292 M8 68H292"/>
    @if($linePoints->count() > 1)
        <polyline points="{{ $linePoints->map(fn ($point) => implode(',', $point))->implode(' ') }}"/>
    @endif
    @foreach($linePoints as [$x, $y])
        <path class="sales-line-dot" d="M{{ $x }} {{ $y }}h.01"/>
    @endforeach
</svg>
