@extends('layouts.app')
@section('title', $child->exists ? 'Edit Child Profile' : 'Add Child Profile')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('children.index') }}" class="small">← Back to My Children</a>
            <h1>{{ $child->exists ? 'Edit ' . $child->cName : 'Add Child Profile' }}</h1>
        </div>
    </div>

    <div class="card" style="max-width:720px">
        @include('children._fields', ['action' => $action, 'method' => $method, 'cancel' => route('children.index')])
    </div>
@endsection
