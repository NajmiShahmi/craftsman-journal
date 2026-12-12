@extends('layouts.aesss')

@section('title', 'UI Design System Demo')

@section('content')
    <x-aesss.page-header title="AESSS UI Design System" subtitle="Shared components and styles for every module.">
        <x-aesss.button href="#" variant="primary">Primary Action</x-aesss.button>
        <x-aesss.button href="#" variant="secondary">Secondary</x-aesss.button>
    </x-aesss.page-header>

    <div class="aesss-dashboard-grid">
        <x-aesss.stat-card label="Registered Users" value="120" detail="Dashboard summary" tone="blue" />
        <x-aesss.stat-card label="Screenings" value="45" detail="Dashboard summary" tone="lavender" />
        <x-aesss.stat-card label="Reports" value="18" detail="Dashboard summary" tone="sage" />
        <x-aesss.stat-card label="Activities" value="32" detail="Dashboard summary" tone="peach" />
    </div>

    <x-aesss.card>
        <h2>Buttons</h2>
        <div class="aesss-page-heading-actions">
            <x-aesss.button variant="primary">Primary</x-aesss.button>
            <x-aesss.button variant="secondary">Secondary</x-aesss.button>
            <x-aesss.button variant="success">Success</x-aesss.button>
            <x-aesss.button variant="highlight">Peach</x-aesss.button>
            <x-aesss.button variant="danger">Delete</x-aesss.button>
            <x-aesss.button variant="outline">Cancel</x-aesss.button>
        </div>
    </x-aesss.card>

    <x-aesss.card>
        <h2>Form Field</h2>
        <x-aesss.form-field label="Example question" name="example_question" placeholder="Enter text here" required />
    </x-aesss.card>

    <x-aesss.card>
        <h2>Table Style</h2>
        <div class="aesss-table-wrap">
            <table class="aesss-table">
                <thead><tr><th>Name</th><th>Module</th><th>Status</th></tr></thead>
                <tbody><tr><td>Example Record</td><td>Screening</td><td>Active</td></tr></tbody>
            </table>
        </div>
    </x-aesss.card>
@endsection
