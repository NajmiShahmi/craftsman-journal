@props(['title', 'subtitle' => null])

<div class="aesss-page-heading">
    <div class="aesss-page-heading-text">
        <h1>{{ $title }}</h1>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    <div class="aesss-page-heading-actions">{{ $slot }}</div>
</div>
