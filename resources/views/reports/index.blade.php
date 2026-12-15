@extends('layouts.aesss')

@section('title', 'Reporting')

@include('reports._styles')

@section('content')
    <x-aesss.page-header
        title="Reporting"
        subtitle="Create, view and manage screening and usage reports."
    >
        <x-aesss.button href="{{ route('reports.create') }}" variant="primary">+ New Report</x-aesss.button>
    </x-aesss.page-header>

    <div class="rp-who">
        <span>Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(\App\Models\Report::roleOf(auth()->user())) }})</span>
        @if(Route::has('auth.logout'))
            · <form method="POST" action="{{ route('auth.logout') }}">@csrf<button class="rp-link" type="submit">Log out</button></form>
        @endif
    </div>

    <div class="aesss-dashboard-grid" style="margin-bottom: 22px;">
        <x-aesss.stat-card label="Total reports" :value="$stats['total']" detail="{{ $isAdmin ? 'All users' : 'Your reports' }}" tone="blue" />
        <x-aesss.stat-card label="Active" :value="$stats['active']" detail="Ready to open" tone="sage" />
        <x-aesss.stat-card label="Archived" :value="$stats['archived']" detail="Kept for records" tone="lavender" />
        <x-aesss.stat-card label="This month" :value="$stats['month']" detail="{{ now()->format('F Y') }}" tone="peach" />
    </div>

    <x-aesss.card padding="compact">
        <form method="GET" action="{{ route('reports.index') }}" class="rp-filters">
            <div>
                <label for="type">Report type</label>
                <select id="type" name="type" class="aesss-input">
                    <option value="">All types</option>
                    @foreach(\App\Models\Report::TYPES as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status">Status</label>
                <select id="status" name="status" class="aesss-input">
                    <option value="">All statuses</option>
                    @foreach(\App\Models\Report::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="child">Child</label>
                <select id="child" name="child" class="aesss-input">
                    <option value="">All children</option>
                    @foreach($children as $child)
                        <option value="{{ $child->cID }}" @selected((string) request('child') === (string) $child->cID)>{{ $child->cName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rp-actions">
                <x-aesss.button type="submit" variant="secondary">Filter</x-aesss.button>
                <x-aesss.button href="{{ route('reports.index') }}" variant="outline">Clear</x-aesss.button>
            </div>
        </form>
    </x-aesss.card>

    @if($reports->isEmpty())
        <x-aesss.card>
            <div class="rp-empty">
                <div class="rp-empty-icon">📄</div>
                <h3>No reports yet</h3>
                <p>Create your first report to see it here.</p>
                <x-aesss.button href="{{ route('reports.create') }}" variant="primary">+ New Report</x-aesss.button>
            </div>
        </x-aesss.card>
    @else
        <div class="aesss-table-wrap">
            <table class="aesss-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Report</th>
                        <th>Period</th>
                        <th>Created</th>
                        @if($isAdmin)<th>Requested by</th>@endif
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td>#{{ $report->rpID }}</td>
                            <td>
                                <span class="rp-type">{{ $report->rpType }}</span>
                                <span class="rp-sub">
                                    {{ $report->isUsage() ? 'Whole system' : $report->childReport?->childName() }}
                                </span>
                            </td>
                            <td>{{ $report->rpPeriodStart->format('d M Y') }} to {{ $report->rpPeriodEnd->format('d M Y') }}</td>
                            <td>{{ $report->rpGeneratedDateTime->format('d M Y, h:i A') }}</td>
                            @if($isAdmin)<td>{{ $report->requester?->name }}</td>@endif
                            <td><span class="rp-badge rp-badge-{{ $report->rpStatus }}">{{ $report->rpStatus }}</span></td>
                            <td>
                                <div class="rp-actions">
                                    <x-aesss.button href="{{ route('reports.show', $report) }}" variant="primary">View</x-aesss.button>
                                    @if($isAdmin)
                                        <x-aesss.button href="{{ route('reports.edit', $report) }}" variant="highlight">Edit</x-aesss.button>
                                        <form method="POST" action="{{ route('reports.destroy', $report) }}"
                                              onsubmit="return confirm('Delete report #{{ $report->rpID }}? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <x-aesss.button type="submit" variant="danger">Delete</x-aesss.button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($reports->hasPages())
            <div class="rp-pagination">
                <ul class="pagination">
                    <li class="{{ $reports->onFirstPage() ? 'disabled' : '' }}">
                        @if($reports->onFirstPage())<span>← Previous</span>@else<a href="{{ $reports->previousPageUrl() }}">← Previous</a>@endif
                    </li>
                    <li class="disabled"><span>Page {{ $reports->currentPage() }} of {{ $reports->lastPage() }}</span></li>
                    <li class="{{ $reports->hasMorePages() ? '' : 'disabled' }}">
                        @if($reports->hasMorePages())<a href="{{ $reports->nextPageUrl() }}">Next →</a>@else<span>Next →</span>@endif
                    </li>
                </ul>
            </div>
        @endif
    @endif
@endsection
