@extends('layouts.aesss')

@section('title', 'Edit Report #' . $report->rpID)

@include('reports._styles')

@section('content')
    <x-aesss.page-header
        title="Edit Report #{{ $report->rpID }}"
        subtitle="{{ $report->rpType }} · {{ $report->isUsage() ? 'Whole system' : $report->childReport?->childName() }}"
    >
        <x-aesss.button href="{{ route('reports.show', $report) }}" variant="outline">← Back to report</x-aesss.button>
    </x-aesss.page-header>

    <x-aesss.card padding="large">
        <form method="POST" action="{{ route('reports.update', $report) }}">
            @csrf
            @method('PUT')

            <div class="aesss-form-field">
                <label for="rpStatus">Status <span class="aesss-required">*</span></label>
                <select id="rpStatus" name="rpStatus" class="aesss-input">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected(old('rpStatus', $report->rpStatus) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <small class="aesss-field-hint">Archived reports stay in the system but are marked as old records.</small>
                @error('rpStatus')<small class="aesss-field-error">{{ $message }}</small>@enderror
            </div>

            <x-aesss.alert type="info" class="rp-note">
                Only the status can be changed. The report figures are a saved copy of the data and are never edited.
            </x-aesss.alert>

            <div class="rp-actions">
                <x-aesss.button type="submit" variant="success">Save changes</x-aesss.button>
                <x-aesss.button href="{{ route('reports.show', $report) }}" variant="outline">Cancel</x-aesss.button>
            </div>
        </form>
    </x-aesss.card>
@endsection
