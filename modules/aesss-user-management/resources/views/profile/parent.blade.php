@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">Profile management</div>
            <h1>My Profile</h1>
            <p class="muted">Keep your guardian details, your child's information and your password up to date.</p>
        </div>
    </div>

    <div class="grid grid-60-40">
        {{-- Part 1: Guardian details --}}
        <div class="card">
            <div class="card-head"><h3>Guardian details</h3><span class="badge badge-active">Active</span></div>
            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf @method('PUT')
                @include('partials.field', ['name' => 'name', 'label' => 'Full name', 'icon' => 'user', 'value' => old('name', $parent->pName), 'required' => true])
                <div class="grid grid-2" style="gap:0 14px">
                    @include('partials.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'icon' => 'mail', 'value' => old('email', $user->ucaEmail), 'required' => true])
                    @include('partials.field', ['name' => 'phone', 'label' => 'Phone number', 'icon' => 'phone', 'value' => old('phone', $parent->pPhoneNumber), 'required' => true])
                </div>
                <div class="grid grid-2" style="gap:0 14px">
                    @include('partials.field', ['name' => 'username', 'label' => 'Username (for login)', 'icon' => 'user', 'value' => old('username', $user->ucaUsername), 'required' => true])
                    @include('partials.field', ['name' => 'address', 'label' => 'Address', 'icon' => 'map', 'value' => old('address', $parent->pAddress)])
                </div>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </form>
        </div>

        {{-- Part 3: Account security --}}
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

    {{-- Part 2: Child information --}}
    <div class="card mt">
        <div class="card-head">
            <h3>Child information</h3>
            <a href="{{ route('children.index') }}" class="btn btn-outline btn-sm">Manage my children</a>
        </div>
        @forelse ($children as $c)
            <div class="row between" style="padding:10px 0;border-bottom:1px solid var(--line)">
                <div class="who row">
                    @include('partials.avatar', ['child' => $c])
                    <div>
                        <b>{{ $c->cName }}</b>
                        <div class="small muted">{{ $c->cGender }} · born {{ $c->cDateOfBirth->format('d M Y') }} · {{ $c->ageText() }}</div>
                    </div>
                </div>
                <a href="{{ route('children.edit', $c->cID) }}" class="btn btn-outline btn-sm">@include('partials.icon', ['name' => 'edit', 'class' => 'icon-sm']) Edit</a>
            </div>
        @empty
            <div class="empty">No child profile yet. <a href="{{ route('children.create') }}">Add one now</a>.</div>
        @endforelse
    </div>
@endsection
