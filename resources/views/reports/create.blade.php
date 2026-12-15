@extends('layouts.aesss')

@section('title', 'New Report')

@include('reports._styles')

@section('content')
    <x-aesss.page-header
        title="New Report"
        subtitle="Choose a report type and a period. The system collects the figures for you."
    >
        <x-aesss.button href="{{ route('reports.index') }}" variant="outline">← Back to reports</x-aesss.button>
    </x-aesss.page-header>

    @if(empty($types))
        <x-aesss.alert type="warning">Your role cannot request reports.</x-aesss.alert>
    @else
        <x-aesss.card padding="large">
            <form method="POST" action="{{ route('reports.store') }}" id="report-form">
                @csrf

                <h3>1. Report type</h3>
                @php
                    $descriptions = [
                        'Progress Report'         => 'Screenings, latest risk level and game stars for your child.',
                        'Child Screening History' => 'All screening results for one screened child.',
                        'System Usage Report'     => 'Totals for the whole system: children, screenings, risk levels, games.',
                    ];
                    $default = (! $hasChildren && in_array('System Usage Report', $types, true)) ? 'System Usage Report' : $types[0];
                    $selected = old('rpType', $default);
                @endphp
                <div class="rp-type-cards">
                    @foreach($types as $type)
                        <label class="rp-type-card">
                            <input type="radio" name="rpType" value="{{ $type }}" @checked($selected === $type)>
                            <strong>{{ $type }}</strong>
                            <small>{{ $descriptions[$type] }}</small>
                        </label>
                    @endforeach
                </div>
                @error('rpType')<small class="aesss-field-error">{{ $message }}</small>@enderror

                <div id="child-field">
                    <h3>2. Child</h3>
                    <div class="aesss-form-field">
                        <label for="cID">Child <span class="aesss-required">*</span></label>
                        <select id="cID" name="cID" class="aesss-input">
                            <option value="">Choose a child</option>
                            @foreach($children as $child)
                                <option value="{{ $child->cID }}" @selected((string) old('cID') === (string) $child->cID)>
                                    {{ $child->cName }} (born {{ \Illuminate\Support\Carbon::parse($child->cDateOfBirth)->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                        @if(! $hasChildren)
                            <small class="aesss-field-hint">Child profiles come from the User Management module, which is not merged yet. You can still create a System Usage Report.</small>
                        @elseif($children->isEmpty())
                            <small class="aesss-field-hint">No children available for your account yet.</small>
                        @endif
                        @error('cID')<small class="aesss-field-error">{{ $message }}</small>@enderror
                    </div>
                </div>

                <h3><span id="period-step">3</span>. Period</h3>
                <div class="rp-grid-2">
                    <x-aesss.form-field label="Start date" name="rpPeriodStart" type="date" :required="true"
                        value="{{ old('rpPeriodStart', now()->subMonths(3)->toDateString()) }}" max="{{ now()->toDateString() }}" />
                    <x-aesss.form-field label="End date" name="rpPeriodEnd" type="date" :required="true"
                        value="{{ old('rpPeriodEnd', now()->toDateString()) }}" max="{{ now()->toDateString() }}"
                        hint="The end date cannot be before the start date or in the future." />
                </div>

                <x-aesss.alert type="info" class="rp-note">
                    Reports show scores and risk levels only. They are not a medical diagnosis.
                </x-aesss.alert>

                <div class="rp-actions">
                    <x-aesss.button type="submit" variant="success">Create Report</x-aesss.button>
                    <x-aesss.button href="{{ route('reports.index') }}" variant="outline">Cancel</x-aesss.button>
                </div>
            </form>
        </x-aesss.card>
    @endif
@endsection

@push('scripts')
<script>
    // Hide the child field for the System Usage Report (it belongs to no single child).
    (function () {
        const form = document.getElementById('report-form');
        if (!form) return;
        const childField = document.getElementById('child-field');
        const step = document.getElementById('period-step');
        function refresh() {
            const checked = form.querySelector('input[name="rpType"]:checked');
            const isUsage = checked && checked.value === 'System Usage Report';
            childField.style.display = isUsage ? 'none' : '';
            step.textContent = isUsage ? '2' : '3';
        }
        form.querySelectorAll('input[name="rpType"]').forEach(r => r.addEventListener('change', refresh));
        refresh();
    })();
</script>
@endpush
