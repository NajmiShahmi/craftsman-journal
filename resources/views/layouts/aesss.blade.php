<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AESSS') | Autism Early Screening Support System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/aesss-theme.css') }}">
    @stack('styles')
</head>
<body>
    <header class="aesss-header">
        <a class="aesss-brand" href="{{ Route::has('dashboard.index') ? route('dashboard.index') : url('/') }}">
            <span class="aesss-brand-icon">A</span>
            <span class="aesss-brand-copy">
                <strong>AESSS</strong>
                <small>Autism Early Screening Support System</small>
            </span>
        </a>
        <button class="aesss-mobile-menu" type="button" aria-label="Open navigation"
            onclick="document.querySelector('.aesss-navbar').classList.toggle('is-open')">☰</button>
    </header>

    <nav class="aesss-navbar">
        @php
            $aesssNav = [
                ['label' => 'Dashboard', 'route' => 'dashboard.index', 'pattern' => 'dashboard.*'],
                ['label' => 'User Management', 'route' => 'users.index', 'pattern' => 'users.*'],
                ['label' => 'Screening', 'route' => 'screening.index', 'pattern' => 'screening.*'],
                ['label' => 'Reporting', 'route' => 'reports.index', 'pattern' => 'reports.*'],
                ['label' => 'Notifications', 'route' => 'notifications.index', 'pattern' => 'notifications.*'],
                ['label' => 'Games', 'route' => 'game.instruction', 'pattern' => 'game.*'],
            ];
        @endphp
        @foreach($aesssNav as $item)
            @if(Route::has($item['route']))
                <a href="{{ route($item['route']) }}"
                   class="{{ request()->routeIs($item['pattern']) ? 'active' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </nav>

    <main class="aesss-page">
        @if(session('success'))
            <x-aesss.alert type="success">{{ session('success') }}</x-aesss.alert>
        @endif
        @if(session('error'))
            <x-aesss.alert type="error">{{ session('error') }}</x-aesss.alert>
        @endif
        @if($errors->any())
            <x-aesss.alert type="error">
                <strong>Please check the following:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </x-aesss.alert>
        @endif

        @yield('content')
    </main>

    <footer class="aesss-footer">
        <span>AESSS</span> · Autism Early Screening Support System
    </footer>

    @stack('scripts')
</body>
</html>
