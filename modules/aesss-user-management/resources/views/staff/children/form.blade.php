@extends('layouts.app')
@section('title', $child->exists ? 'Edit Child Profile' : 'Add Child Profile')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('staff.children.index') }}" class="small">← Back to Child Profiles</a>
            <h1>{{ $child->exists ? 'Edit ' . $child->cName : 'Add Child Profile' }}</h1>
        </div>
    </div>

    <div class="card" style="max-width:720px">
        @include('children._fields', [
            'action' => $child->exists ? route('staff.children.update', $child->cID) : route('staff.children.store'),
            'method' => $child->exists ? 'PUT' : 'POST',
            'cancel' => route('staff.children.index'),
            'parents' => $parents,
        ])
    </div>
@endsection
