@extends('layouts.app')
@section('title', 'Child Profile')
@section('content')
    @php $staff = \App\Support\Role::isStaff(); @endphp
    <a href="{{ $backRoute }}">← Back</a>
    <div class="card mt">
        @include('partials.avatar', ['child' => $child, 'size' => 'xl'])
        <h1>{{ $child->cName }}</h1>
        <p>Born {{ $child->cDateOfBirth->format('d M Y') }} · {{ $child->ageText() }} · {{ $child->cGender }}</p>
        @if ($staff && $child->parentProfile)
            <p>Parent <a href="{{ route('staff.parents.show', $child->pID) }}">{{ $child->parentProfile->pName }}</a></p>
        @endif
        <a class="btn btn-outline" href="{{ $staff ? route('staff.children.edit', $child->cID) : route('children.edit', $child->cID) }}">Edit</a>
    </div>
@endsection
