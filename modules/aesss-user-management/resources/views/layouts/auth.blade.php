<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · AESSS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/aesss.css') }}">
</head>
<body>
<div class="auth">
    <section class="auth-hero">
        @include('partials.logo')
        <div class="eyebrow">Supporting every step</div>
        <h1>Small steps today.<br>Brighter tomorrows.</h1>
        <p>A secure and caring space for families and professionals supporting early childhood development.</p>
        <img src="{{ asset('images/kids.png') }}" alt="Two children playing with blocks">
    </section>
    <section class="auth-form">
        <div class="auth-box">
            @yield('content')
        </div>
    </section>
</div>
@stack('scripts')
</body>
</html>
