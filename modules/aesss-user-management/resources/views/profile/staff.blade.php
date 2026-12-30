@extends('layouts.app')
@section('title', 'My Staff Profile')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">User management</div>
            <h1>My Staff Profile</h1>
            <p class="muted">View and update your staff account information.</p>
        </div>
    </div>

    <div class="grid grid-60-40">
        <div class="card">
            <div class="card-head"><h3>Staff details</h3><span class="badge badge-blue">Admin / NGO Staff</span></div>
            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf @method('PUT')
                @include('partials.field', ['name' => 'name', 'label' => 'Full name', 'icon' => 'user', 'value' => old('name', $staff->sName), 'required' => true])
                <div class="grid grid-2" style="gap:0 14px">
                    @include('partials.field', ['name' => 'email', 'label' => 'Email address (for login)', 'type' => 'email', 'icon' => 'mail', 'value' => old('email', $user->ucaEmail), 'required' => true])
                    @include('partials.field', ['name' => 'phone', 'label' => 'Phone number', 'icon' => 'phone', 'value' => old('phone', $staff->sPhoneNumber), 'required' => true])
                </div>
                @include('partials.field', ['name' => 'organization', 'label' => 'Organization', 'icon' => 'building', 'value' => old('organization', $staff->sOrganization)])
                <p class="small muted">Account created on {{ optional($user->ucaCreatedAt)->format('d M Y') ?? '-' }}</p>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </form>
        </div>

        <div class="card">
            <div class="card-head"><h3>Account security</h3>@include('partials.icon', ['name' => 'lock'])</div>
            <form method="POST" action="{{ route('profile.password') }}" novalidate>
                @csrf @method('PUT')
                @include('partials.field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'icon' => 'lock', 'required' => true, 'autocomplete' => 'current-password'])
                @include('partials.field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'icon' => 'lock', 'required' => true, 'autocomplete' => 'new-password'])
                @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'icon' => 'lock', 'required' => true, 'autocomplete' => 'new-password'])
                <ul class="hint-list" style="margin:-6px 0 14px"><li>At least 8 characters, with a letter and a number</li></ul>
                <button class="btn btn-secondary" type="submit">Change password</button>
            </form>
        </div>
    </div>
@endsection
