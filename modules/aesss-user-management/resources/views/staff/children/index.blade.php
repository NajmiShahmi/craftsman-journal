@extends('layouts.app')
@section('title', 'Child Profiles')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">User management</div>
            <h1>Child Profiles</h1>
            <p class="muted">All children registered in AESSS.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <form method="GET" class="search-box">
                @include('partials.icon', ['name' => 'search'])
                <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search by child or parent name…" aria-label="Search children">
            </form>
            <a href="{{ route('staff.children.create') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'plus']) Add Child Profile</a>
        </div>

        @if ($children->isEmpty())
            <div class="empty">{{ request('search') ? 'No child matches your search.' : 'No child profiles yet.' }}</div>
        @else
            <div class="table-wrap"><table class="table">
                <thead><tr><th>Child</th><th>Parent</th><th>Date of birth</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach ($children as $c)
                    <tr>
                        <td><div class="who">@include('partials.avatar', ['child' => $c])<div><b>{{ $c->cName }}</b><div class="small muted">{{ $c->cGender }}</div></div></div></td>
                        <td>{{ optional($c->parentProfile)->pName }}</td>
                        <td class="nowrap">{{ $c->cDateOfBirth->format('d M Y') }}<div class="small muted">{{ $c->ageText() }}</div></td>

                        <td class="nowrap">
                            <a class="icon-btn" href="{{ route('staff.children.show', $c->cID) }}" title="View">@include('partials.icon', ['name' => 'eye'])</a>
                            <a class="icon-btn" href="{{ route('staff.children.edit', $c->cID) }}" title="Edit">@include('partials.icon', ['name' => 'edit'])</a>
                            <form method="POST" action="{{ route('staff.children.destroy', $c->cID) }}" class="inline"
                                  onsubmit="return confirm('Delete {{ addslashes($c->cName) }}? All screening and game records of this child will also be deleted.');">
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
