@props(['type' => 'success'])

<div {{ $attributes->merge(['class' => 'aesss-alert aesss-alert-' . $type]) }}>
    {{ $slot }}
</div>
