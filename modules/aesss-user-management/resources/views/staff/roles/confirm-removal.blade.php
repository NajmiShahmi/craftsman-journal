@extends('layouts.app')
@section('title', 'Remove Staff Access')

@section('content')
    <div class="card">
        <h1>Remove Staff access</h1>
        <p>Remove Staff access from <b>{{ $account->ucaEmail }}</b>?</p>
        <p class="muted">The account and any Parent profile will remain.</p>
        <form method="POST" action="{{ route('staff.roles.remove', $account->uacID) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-primary">Remove Staff access</button>
            <a class="btn btn-outline" href="{{ route('staff.roles.index') }}">Cancel</a>
        </form>
    </div>
@endsection
