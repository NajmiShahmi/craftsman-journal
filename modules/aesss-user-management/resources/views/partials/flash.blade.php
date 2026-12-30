@if (session('success'))
    <div class="alert alert-success" role="status">@include('partials.icon', ['name' => 'check']) <div>{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="alert alert-error" role="alert">@include('partials.icon', ['name' => 'alert']) <div>{{ session('error') }}</div></div>
@endif
@if (session('info'))
    <div class="alert alert-info" role="status">@include('partials.icon', ['name' => 'alert']) <div>{{ session('info') }}</div></div>
@endif
@if ($errors->any() && empty($hideErrorSummary))
    <div class="alert alert-error" role="alert">
        @include('partials.icon', ['name' => 'alert'])
        <div>Please check the form:
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    </div>
@endif
