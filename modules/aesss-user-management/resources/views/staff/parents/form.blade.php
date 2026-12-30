@extends('layouts.app')
@section('title', $parent->exists ? 'Edit Parent Profile' : 'Add Parent Profile')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('staff.parents.index') }}" class="small">← Back to Parent Profiles</a>
            <h1>{{ $parent->exists ? 'Edit ' . $parent->pName : 'Add Parent Profile' }}</h1>
        </div>
    </div>

    <div class="card" style="max-width:760px">
        <form method="POST" action="{{ $parent->exists ? route('staff.parents.update', $parent->pID) : route('staff.parents.store') }}" novalidate>
            @csrf
            @if ($parent->exists) @method('PUT') @endif

            @include('partials.field', ['name' => 'name', 'label' => 'Full name', 'icon' => 'user', 'value' => old('name', $parent->pName), 'required' => true])
            <div class="grid grid-2" style="gap:0 14px">
                @include('partials.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'icon' => 'mail', 'value' => old('email', $account->ucaEmail), 'required' => true])
                @include('partials.field', ['name' => 'username', 'label' => 'Username', 'icon' => 'user', 'value' => old('username', $account->ucaUsername), 'required' => true])
            </div>
            <div class="grid grid-2" style="gap:0 14px">
                @include('partials.field', ['name' => 'phone', 'label' => 'Phone number', 'icon' => 'phone', 'value' => old('phone', $parent->pPhoneNumber), 'required' => true])
                @include('partials.field', ['name' => 'address', 'label' => 'Address', 'icon' => 'map', 'value' => old('address', $parent->pAddress)])
            </div>

            @if ($parent->exists)
                <div class="form-group">
                    <label for="status">Account status <span class="req">*</span></label>
                    <select id="status" name="status" class="input" style="max-width:240px">
                        @foreach (['Active', 'Inactive'] as $st)
                            <option value="{{ $st }}" {{ old('status', $account->ucaStatus) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <div class="small muted" style="margin-top:4px">An inactive account cannot log in.</div>
                </div>
            @else
                @include('partials.field', ['name' => 'password', 'label' => 'Temporary password', 'type' => 'password', 'icon' => 'lock', 'required' => true, 'autocomplete' => 'new-password'])
                <ul class="hint-list" style="margin:-8px 0 14px"><li>At least 8 characters, with a letter and a number. Give it to the parent so they can log in.</li></ul>
            @endif

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">{{ $parent->exists ? 'Save changes' : 'Add parent' }}</button>
                <a class="btn btn-outline" href="{{ route('staff.parents.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
