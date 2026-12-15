@extends('layouts.aesss')

@section('title', 'Report #' . $report->rpID)

@include('reports._styles')

@section('content')
    <x-aesss.page-header
        title="{{ $report->rpType }}"
        subtitle="Report #{{ $report->rpID }} · {{ $report->rpPeriodStart->format('d M Y') }} to {{ $report->rpPeriodEnd->format('d M Y') }}"
    >
        <x-aesss.button href="{{ route('reports.index') }}" variant="outline">← Back</x-aesss.button>
        <x-aesss.button type="button" variant="secondary" onclick="window.print()">Print</x-aesss.button>
        @if($isAdmin)
            <x-aesss.button href="{{ route('reports.edit', $report) }}" variant="highlight">Edit status</x-aesss.button>
            <form method="POST" action="{{ route('reports.destroy', $report) }}" style="margin:0"
                  onsubmit="return confirm('Delete report #{{ $report->rpID }}? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <x-aesss.button type="submit" variant="danger">Delete</x-aesss.button>
            </form>
        @endif
    </x-aesss.page-header>

    <x-aesss.card>
        <h2>Report details</h2>
        <dl class="rp-detail">
            <dt>Report type</dt><dd>{{ $report->rpType }}</dd>
            <dt>Subject</dt>
            <dd>
                @if($report->isUsage())
                    Whole system
                @else
                    {{ $report->childReport?->childName() }}
                @endif
            </dd>
            <dt>Period</dt><dd>{{ $report->rpPeriodStart->format('d M Y') }} to {{ $report->rpPeriodEnd->format('d M Y') }}</dd>
            <dt>Requested by</dt><dd>{{ $report->requester?->name }}</dd>
            <dt>Created</dt><dd>{{ $report->rpGeneratedDateTime->format('d M Y, h:i A') }}</dd>
            <dt>Status</dt><dd><span class="rp-badge rp-badge-{{ $report->rpStatus }}">{{ $report->rpStatus }}</span></dd>
        </dl>
    </x-aesss.card>

    @if($report->isUsage() && $report->usageReport)
        @php
            $u = $report->usageReport;
            $riskTotal = max(1, $u->urLowRiskCount + $u->urMediumRiskCount + $u->urHighRiskCount);
            $noData = $u->urTotalScreenings === 0 && $u->urTotalGameSessions === 0;
        @endphp

        @if($noData)
            <x-aesss.alert type="warning">No data was found in this period, so all counts are zero.</x-aesss.alert>
        @endif

        <div class="aesss-dashboard-grid" style="margin-bottom: 22px;">
            <x-aesss.stat-card label="Children screened" :value="$u->urTotalChildren" tone="blue" />
            <x-aesss.stat-card label="Total screenings" :value="$u->urTotalScreenings" tone="lavender" />
            <x-aesss.stat-card label="Game sessions" :value="$u->urTotalGameSessions" tone="sage" />
            <x-aesss.stat-card label="High risk results" :value="$u->urHighRiskCount" tone="peach" />
        </div>

        <x-aesss.card>
            <h2>Results by risk level</h2>
            @foreach([['Low', $u->urLowRiskCount, 'var(--aesss-sage)'], ['Medium', $u->urMediumRiskCount, 'var(--aesss-peach)'], ['High', $u->urHighRiskCount, '#F4B6BC']] as [$label, $count, $colour])
                <strong>{{ $label }}</strong> · {{ $count }} ({{ round($count / $riskTotal * 100) }}%)
                <div class="rp-bar"><span style="width: {{ $count / $riskTotal * 100 }}%; background: {{ $colour }};"></span></div>
            @endforeach
        </x-aesss.card>
    @elseif($report->childReport)
        @php
            $c = $report->childReport;
            $noData = $c->crTotalScreenings === 0 && $c->crTotalGameSessions === 0;
        @endphp

        @if($noData)
            <x-aesss.alert type="warning">No data was found for this child in this period, so all counts are zero.</x-aesss.alert>
        @endif

        <div class="aesss-dashboard-grid" style="margin-bottom: 22px;">
            <x-aesss.stat-card label="Screenings" :value="$c->crTotalScreenings" detail="Completed in this period" tone="blue" />
            <x-aesss.stat-card label="Latest score" :value="$c->crLatestScore !== null ? $c->crLatestScore + 0 : '-'" detail="From the latest screening" tone="lavender" />
            <x-aesss.stat-card label="Game sessions" :value="$c->crTotalGameSessions" detail="Played in this period" tone="sage" />
            <x-aesss.stat-card label="Total stars" :value="'⭐ ' . $c->crTotalStars" detail="Earned in games" tone="peach" />
        </div>

        <x-aesss.card>
            <h2>Latest risk level</h2>
            @if($c->crLatestRiskLevel)
                <span class="rp-badge rp-risk-{{ $c->crLatestRiskLevel }}" style="font-size: 15px; padding: 8px 18px;">{{ $c->crLatestRiskLevel }} risk</span>
            @else
                <p>No screening was completed in this period.</p>
            @endif
        </x-aesss.card>
    @endif

    <x-aesss.alert type="info" class="rp-note">
        This report is a saved copy of the data on {{ $report->rpGeneratedDateTime->format('d M Y') }}. Its figures do not change.
        To see newer figures, create a new report. Reports show scores and risk levels only. They are not a medical diagnosis.
    </x-aesss.alert>
@endsection
