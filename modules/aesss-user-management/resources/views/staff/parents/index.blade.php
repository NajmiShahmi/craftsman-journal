@extends('layouts.app')
@section('title', 'Parent Profiles')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">User management</div>
            <h1>Parent Profiles</h1>
            <p class="muted">View, add, and maintain all registered parent profiles.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <form method="GET" class="search-box">
                @include('partials.icon', ['name' => 'search'])
                <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, email or username…" aria-label="Search parents">
            </form>
            <a href="{{ route('staff.parents.create') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'plus']) Add Parent Profile</a>
        </div>

        @if ($parents->isEmpty())
            <div class="empty">{{ request('search') ? 'No parent profile matches your search.' : 'No parent profiles yet.' }}</div>
        @else
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Parent</th><th>Contact</th><th>Children</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach ($parents as $p)
                    <tr>
                        <td><div class="who"><span class="avatar blue">{{ $p->initials() }}</span><div><b>{{ $p->pName }}</b><div class="small muted">{{ '@' . $p->account->ucaUsername }}</div></div></div></td>
                        <td><div>{{ $p->account->ucaEmail }}</div><div class="small muted">{{ $p->pPhoneNumber }}</div></td>
                        <td><span class="badge badge-blue">{{ $p->children_count }}</span></td>
                        <td><span class="badge badge-{{ strtolower($p->account->ucaStatus) }}">{{ $p->account->ucaStatus }}</span></td>
                        <td class="nowrap">
                            <a class="icon-btn" href="{{ route('staff.parents.show', $p->pID) }}" title="View">@include('partials.icon', ['name' => 'eye'])</a>
                            <a class="icon-btn" href="{{ route('staff.parents.edit', $p->pID) }}" title="Edit">@include('partials.icon', ['name' => 'edit'])</a>
                            <form method="POST" action="{{ route('staff.parents.destroy', $p->pID) }}" class="inline"
                                  onsubmit="return confirm('Delete {{ addslashes($p->pName) }}? Their children and all records will also be deleted.');">
                                @csrf @method('DELETE')
                                <button class="icon-btn danger" type="submit" title="Delete">@include('partials.icon', ['name' => 'trash'])</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </div>
@endsection
