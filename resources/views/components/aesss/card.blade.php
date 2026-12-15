@props(['padding' => 'normal'])

<section {{ $attributes->merge(['class' => 'aesss-card aesss-card-' . $padding]) }}>
    {{ $slot }}
</section>
