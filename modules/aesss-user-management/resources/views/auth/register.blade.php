@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')
    @php $type = old('account_type', 'child'); @endphp

    <h1>Create your account</h1>
    <p class="muted">Join AESSS and begin your family's journey.</p>

    @include('partials.flash', ['hideErrorSummary' => true])

    <div class="section-title">Select account type</div>
    <div class="role-cards">
        <label class="role-card">
            <input type="radio" name="type_switch" value="child" {{ $type === 'child' ? 'checked' : '' }}>
            <span class="inner"><span class="avatar">@include('partials.icon', ['name' => 'user'])</span>
                <span><span class="t" style="display:block">Child Account</span><span class="d">For a parent / guardian</span></span></span>
        </label>
        <label class="role-card">
            <input type="radio" name="type_switch" value="staff" {{ $type === 'staff' ? 'checked' : '' }}>
            <span class="inner"><span class="avatar blue">@include('partials.icon', ['name' => 'shield'])</span>
                <span><span class="t" style="display:block">NGO Administrator Staff</span><span class="d">Needs an invitation code</span></span></span>
        </label>
    </div>

    {{-- ================= Child Account ================= --}}
    <form id="form-child" method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" novalidate style="{{ $type === 'child' ? '' : 'display:none' }}">
        @csrf
        <input type="hidden" name="account_type" value="child">

        <div class="section-title">Guardian details</div>
        @include('partials.field', ['name' => 'guardian_name', 'label' => 'Full name', 'icon' => 'user', 'value' => old('guardian_name'), 'placeholder' => 'Your full name', 'required' => true])
        <div class="grid grid-2" style="gap:0 14px">
            @include('partials.field', ['name' => 'guardian_email', 'label' => 'Email address', 'type' => 'email', 'icon' => 'mail', 'value' => old('guardian_email'), 'placeholder' => 'you@example.com', 'required' => true])
            @include('partials.field', ['name' => 'guardian_phone', 'label' => 'Phone number', 'icon' => 'phone', 'value' => old('guardian_phone'), 'placeholder' => '012-345 6789', 'required' => true])
        </div>
        @include('partials.field', ['name' => 'guardian_address', 'label' => 'Address', 'icon' => 'map', 'value' => old('guardian_address'), 'placeholder' => 'Your home address'])

        <div class="section-title">Child information</div>
        <div class="form-group">
            <label for="child_photo">Profile picture</label>
            <input id="child_photo" type="file" name="child_photo" accept="image/*" class="input @error('child_photo') is-invalid @enderror">
            @error('child_photo') <div class="field-error">{{ $message }}</div> @enderror
        </div>
        @include('partials.field', ['name' => 'child_name', 'label' => "Child's full name", 'icon' => 'user', 'value' => old('child_name'), 'placeholder' => "Your child's full name", 'required' => true])
        <div class="grid grid-2" style="gap:0 14px">
            @include('partials.field', ['name' => 'child_dob', 'label' => 'Date of birth', 'type' => 'date', 'icon' => 'calendar', 'value' => old('child_dob'), 'required' => true, 'max' => date('Y-m-d')])
            <div class="form-group">
                <label for="child_gender">Gender <span class="req">*</span></label>
                <select id="child_gender" name="child_gender" class="input @error('child_gender') is-invalid @enderror">
                    <option value="">Choose…</option>
                    <option value="Male" {{ old('child_gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('child_gender') === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('child_gender') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="section-title">Login details</div>
        @include('partials.field', ['name' => 'username', 'label' => 'Username', 'icon' => 'user', 'value' => old('username'), 'placeholder' => 'e.g. sarahlim', 'required' => true, 'autocomplete' => 'username'])
        <div class="grid grid-2" style="gap:0 14px">
            @include('partials.field', ['name' => 'password', 'id' => 'c_password', 'label' => 'Password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'At least 8 characters', 'required' => true, 'autocomplete' => 'new-password'])
            @include('partials.field', ['name' => 'password_confirmation', 'id' => 'c_password2', 'label' => 'Confirm password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'Re-enter password', 'required' => true, 'autocomplete' => 'new-password'])
        </div>
        <ul class="hint-list" style="margin-top:-8px;margin-bottom:14px">
            <li>At least 8 characters</li>
            <li>At least one letter and one number</li>
        </ul>

        <label class="checkbox mb"><input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }}> I agree to the Terms of Service and Privacy Policy (PDPA 2010).</label>
        @error('agree') <div class="field-error" style="margin:-12px 0 12px">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary btn-block btn-lg">Create account</button>
    </form>

    {{-- ================= Staff Account ================= --}}
    <form id="form-staff" method="POST" action="{{ route('register.store') }}" novalidate style="{{ $type === 'staff' ? '' : 'display:none' }}">
        @csrf
        <input type="hidden" name="account_type" value="staff">

        <div class="alert alert-info">@include('partials.icon', ['name' => 'key']) <div>Staff accounts need an invitation code from your NGO administrator.</div></div>
        @include('partials.field', ['name' => 'full_name', 'label' => 'Full name', 'icon' => 'user', 'value' => old('full_name'), 'placeholder' => 'Your full name', 'required' => true])
        <div class="grid grid-2" style="gap:0 14px">
            @include('partials.field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'icon' => 'mail', 'value' => old('email'), 'placeholder' => 'you@ngo.org', 'required' => true])
            @include('partials.field', ['name' => 'phone', 'label' => 'Phone number', 'icon' => 'phone', 'value' => old('phone'), 'placeholder' => '012-345 6789', 'required' => true])
        </div>
        @include('partials.field', ['name' => 'organization', 'label' => 'Organization name', 'icon' => 'building', 'value' => old('organization'), 'placeholder' => 'Your NGO', 'required' => true])
        @include('partials.field', ['name' => 'invitation_code', 'label' => 'Invitation code', 'icon' => 'key', 'value' => old('invitation_code'), 'placeholder' => 'Code from your NGO', 'required' => true])
        <div class="grid grid-2" style="gap:0 14px">
            @include('partials.field', ['name' => 'password', 'id' => 's_password', 'label' => 'Password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'At least 8 characters', 'required' => true, 'autocomplete' => 'new-password'])
            @include('partials.field', ['name' => 'password_confirmation', 'id' => 's_password2', 'label' => 'Confirm password', 'type' => 'password', 'icon' => 'lock', 'placeholder' => 'Re-enter password', 'required' => true, 'autocomplete' => 'new-password'])
        </div>
        <ul class="hint-list" style="margin-top:-8px;margin-bottom:14px">
            <li>At least 8 characters</li>
            <li>At least one letter and one number</li>
        </ul>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Create staff account</button>
    </form>

    <p class="muted" style="text-align:center;margin-top:16px">Already have an account? <a href="{{ route('login') }}"><b>Sign in</b></a></p>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[name="type_switch"]').forEach(function (r) {
        r.addEventListener('change', function () {
            document.getElementById('form-child').style.display = this.value === 'child' ? '' : 'none';
            document.getElementById('form-staff').style.display = this.value === 'staff' ? '' : 'none';
        });
    });
</script>
@endpush
