@extends('layouts.auth')
@section('title', 'Reset Password')

@section('content')
    <h1>Make a new password</h1>
    <p class="muted">Choose a new password for your AESSS account.</p>

    @include('partials.flash', ['hideErrorSummary' => true])

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        @include('partials.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'At least 8 characters', 'required' => true, 'autocomplete' => 'new-password'])
        @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'Re-enter password', 'required' => true, 'autocomplete' => 'new-password'])
        <ul class="hint-list" style="margin-top:-8px;margin-bottom:16px">
            <li>At least 8 characters</li>
            <li>At least one letter and one number</li>
        </ul>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Save new password</button>
    </form>
@endsection
