@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'aesss-btn aesss-btn-' . $variant]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => 'aesss-btn aesss-btn-' . $variant]) }}>
        {{ $slot }}
    </button>
@endif
