@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="card">
        <h1>Welcome, {{ auth()->user()->displayName() }}</h1>
        <p>Use the menu to manage your profile and available accounts.</p>
    </div>
@endsection
