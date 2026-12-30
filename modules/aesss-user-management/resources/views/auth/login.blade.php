@extends('layouts.auth')
@section('title', 'Login')

@section('content')
    @php $role = old('role', session('login_role', 'parent')); @endphp

    <h1>Welcome Back!</h1>
    <p class="muted">Sign in to access your AESSS account.</p>

    @include('partials.flash', ['hideErrorSummary' => true])

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf
        <div class="section-title">Sign in as</div>
        <div class="role-cards">
            <label class="role-card">
                <input type="radio" name="role" value="parent" {{ $role === 'parent' ? 'checked' : '' }}>
                <span class="inner"><span class="avatar">@include('partials.icon', ['name' => 'user'])</span>
                    <span><span class="t" style="display:block">Child / Parent</span><span class="d">Use your username</span></span></span>
            </label>
            <label class="role-card">
                <input type="radio" name="role" value="staff" {{ $role === 'staff' ? 'checked' : '' }}>
                <span class="inner"><span class="avatar blue">@include('partials.icon', ['name' => 'shield'])</span>
                    <span><span class="t" style="display:block">Admin / NGO Staff</span><span class="d">Use your email</span></span></span>
            </label>
        </div>

        <div class="form-group">
            <label for="login" id="loginLabel">{{ $role === 'staff' ? 'Email address' : 'Username' }} <span class="req">*</span></label>
            <div class="input-wrap">
                <span id="loginIcon">@include('partials.icon', ['name' => 'user'])</span>
                <input id="login" name="login" class="input @error('login') is-invalid @enderror" value="{{ old('login') }}"
                       placeholder="{{ $role === 'staff' ? 'you@example.com' : 'Your username' }}" autocomplete="username" autofocus>
            </div>
            @error('login') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        @include('partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'Enter your password', 'required' => true, 'autocomplete' => 'current-password'])

        <div class="row between mb">
            <label class="checkbox"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
            <a href="{{ route('password.forgot') }}">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Sign in</button>
    </form>

    <p class="muted" style="text-align:center;margin-top:16px">New to AESSS? <a href="{{ route('register') }}"><b>Register here</b></a></p>

@endsection

@push('scripts')
<script>
    // Change the login field label when the role changes
    document.querySelectorAll('input[name="role"]').forEach(function (r) {
        r.addEventListener('change', function () {
            var staff = this.value === 'staff';
            document.getElementById('loginLabel').innerHTML = (staff ? 'Email address' : 'Username') + ' <span class="req">*</span>';
            var input = document.getElementById('login');
            input.placeholder = staff ? 'you@example.com' : 'Your username';
            input.focus();
        });
    });
</script>
@endpush
