@props(['label', 'value', 'detail' => null, 'tone' => 'blue'])

<div {{ $attributes->merge(['class' => 'aesss-stat-card aesss-stat-' . $tone]) }}>
    <span class="aesss-stat-label">{{ $label }}</span>
    <strong class="aesss-stat-value">{{ $value }}</strong>
    @if($detail)<small class="aesss-stat-detail">{{ $detail }}</small>@endif
</div>
