@extends('layouts.app')
@section('title', 'Parent Profile')

@section('content')
    <a href="{{ route('staff.parents.index') }}" class="small">← Back to Parent Profiles</a>

    <div class="card mt row" style="gap:20px">
        <span class="avatar blue xl">{{ $parent->initials() }}</span>
        <div style="flex:1">
            <h1 style="margin:0">{{ $parent->pName }}</h1>
            <div class="child-meta" style="margin-top:6px">
                <span>@include('partials.icon', ['name' => 'mail', 'class' => 'icon-sm']) {{ $parent->account->ucaEmail }}</span>
                <span>@include('partials.icon', ['name' => 'phone', 'class' => 'icon-sm']) {{ $parent->pPhoneNumber }}</span>
                <span>@include('partials.icon', ['name' => 'user', 'class' => 'icon-sm']) {{ '@' . $parent->account->ucaUsername }}</span>
                @if ($parent->pAddress)<span>@include('partials.icon', ['name' => 'map', 'class' => 'icon-sm']) {{ $parent->pAddress }}</span>@endif
            </div>
        </div>
        <span class="badge badge-{{ strtolower($parent->account->ucaStatus) }}">{{ $parent->account->ucaStatus }}</span>
        <a href="{{ route('staff.parents.edit', $parent->pID) }}" class="btn btn-outline">@include('partials.icon', ['name' => 'edit', 'class' => 'icon-sm']) Edit</a>
    </div>

    <div class="grid grid-40-60 mt">
        <div class="card">
            <div class="card-head"><h3>Children</h3>
                <a href="{{ route('staff.children.create', ['parent' => $parent->pID]) }}" class="btn btn-outline btn-sm">@include('partials.icon', ['name' => 'plus', 'class' => 'icon-sm']) Add child</a></div>
            @forelse ($children as $c)
                <a href="{{ route('staff.children.show', $c->cID) }}" class="row" style="padding:8px 0;color:var(--navy)">
                    @include('partials.avatar', ['child' => $c]) <span><b>{{ $c->cName }}</b><br><span class="small muted">{{ $c->ageText() }} · {{ $c->cGender }}</span></span>
                </a>
            @empty
                <div class="empty">No children yet.</div>
            @endforelse
        </div>
    </div>
@endsection
