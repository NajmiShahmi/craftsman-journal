@extends('layouts.app')
@section('title', 'My Children')
@section('content')
    <div class="page-head"><h1>My Children</h1>
        <a class="btn btn-primary" href="{{ route('children.create') }}">Add Child</a></div>
    <form method="GET"><input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search children">
        <button class="btn" type="submit">Search</button></form>
    @forelse ($children as $child)
        <div class="card mt">
            <h3>{{ $child->cName }}</h3>
            <p>{{ $child->cGender }} · {{ $child->ageText() }}</p>
            <a class="btn btn-outline" href="{{ route('children.show', $child->cID) }}">View</a>
            <a class="btn btn-outline" href="{{ route('children.edit', $child->cID) }}">Edit</a>
            <form class="inline" method="POST" action="{{ route('children.destroy', $child->cID) }}" onsubmit="return confirm('Delete this child profile?')">
                @csrf @method('DELETE') <button class="btn btn-outline" type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No child profiles found.</p>
    @endforelse
@endsection
