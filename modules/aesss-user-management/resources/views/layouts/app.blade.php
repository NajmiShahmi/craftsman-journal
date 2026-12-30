<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'User Management') · AESSS</title>
    <link rel="stylesheet" href="{{ asset('css/aesss.css') }}">
</head>
<body>
@php $role = \App\Support\Role::current(); $me = auth()->user(); @endphp
<div class="app">
    <aside class="sidebar" id="sidebar">
        @include('partials.logo')
        <div class="side-label">{{ $role === 'staff' ? 'Staff workspace' : 'Parent workspace' }}</div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile') }}">My Profile</a>
            @if ($role === 'staff')
                <a href="{{ route('staff.parents.index') }}">Parent Profiles</a>
                <a href="{{ route('staff.children.index') }}">Child Profiles</a>
                <a href="{{ route('staff.roles.index') }}">Role Assignment</a>
            @else
                <a href="{{ route('children.index') }}">My Children</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </aside>
    <main class="main">
        <header class="topbar"><h2>@yield('title', 'Dashboard')</h2><div class="spacer"></div>{{ $me->displayName() }}</header>
        <div class="content">@include('partials.flash') @yield('content')</div>
    </main>
</div>
@stack('scripts')
</body>
</html>
