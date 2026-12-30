@extends('layouts.app')
@section('title', 'Role Management')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">Access control</div>
            <h1>Role Management</h1>
            <p class="muted">Grant Admin access by creating a Staff Profile for an existing user account.</p>
        </div>
    </div>

    <div class="alert alert-info">
        @include('partials.icon', ['name' => 'shield'])
        <div><b>Profile-based access.</b> A user can have Parent and Admin access. Parent access uses the Parent Profile; Admin access is approved only when a Staff Profile exists for the account.</div>
    </div>

    <div class="card">
        <div class="card-head">
            <div><h3>User accounts</h3><span class="small muted">Search for an account to review its profile access.</span></div>
            <form method="GET" class="search-box">
                @include('partials.icon', ['name' => 'search'])
                <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, email or username…" aria-label="Search accounts">
            </form>
        </div>

        @if ($accounts->isEmpty())
            <div class="empty">No account matches your search.</div>
        @else
            <div class="table-wrap"><table class="table">
                <thead><tr><th>User account</th><th>Parent profile</th><th>Staff profile</th><th>Admin status</th><th>Action</th></tr></thead>
                <tbody>
                @foreach ($accounts as $a)
                    <tr>
                        <td><div class="who"><span class="avatar blue">{{ \App\Models\ChildProfile::makeInitials($a->parentProfile->pName ?? ($a->staffProfile->sName ?? $a->ucaEmail)) }}</span>
                            <div><b>{{ $a->parentProfile->pName ?? ($a->staffProfile->sName ?? '—') }}</b>
                                <div class="small muted">{{ $a->ucaEmail }}{{ $a->ucaUsername ? ' · @' . $a->ucaUsername : '' }}</div></div></div></td>
                        <td>{!! $a->parentProfile ? '<span class="badge badge-low">✓ Exists</span>' : '<span class="badge badge-grey">Not created</span>' !!}</td>
                        <td>{!! $a->staffProfile ? '<span class="badge badge-low">✓ Exists</span>' : '<span class="badge badge-grey">Not created</span>' !!}</td>
                        <td>{!! $a->staffProfile ? '<span class="badge badge-blue">Admin</span>' : '<span class="badge badge-medium">Not assigned</span>' !!}</td>
                        <td>
                            @if ($a->staffProfile)
                                <a class="btn btn-outline btn-sm" href="{{ route('staff.roles.remove.confirm', $a->uacID) }}">Remove Staff access</a>
                            @elseif (! $a->isActive() || ! $a->parentProfile)
                                <span class="small muted">Unavailable</span>
                            @else
                                <form method="POST" action="{{ route('staff.roles.assign', $a->uacID) }}" class="inline"
                                      onsubmit="return confirm('Give this account Admin / NGO Staff access?');">
                                    @csrf
                                    <button class="btn btn-secondary btn-sm" type="submit">Assign Admin Role</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            {{ $accounts->links() }}
        @endif
    </div>
@endsection
