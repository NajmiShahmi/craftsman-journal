@extends('layouts.auth')
@section('title', 'Forgot Password')

@section('content')
    <a href="{{ route('login') }}" class="row" style="gap:6px;margin-bottom:18px">@include('partials.icon', ['name' => 'arrow-left', 'class' => 'icon-sm']) Back to login</a>
    <h1>Forgot password?</h1>
    <p class="muted">Enter the email address of your account. We will send you a link to make a new password.</p>

    @include('partials.flash', ['hideErrorSummary' => true])

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        @include('partials.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'icon' => 'mail', 'value' => old('email'), 'placeholder' => 'you@example.com', 'required' => true])
        <button type="submit" class="btn btn-primary btn-block btn-lg">Send reset link</button>
    </form>
@endsection
