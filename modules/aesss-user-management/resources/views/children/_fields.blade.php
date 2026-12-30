{{-- Child form fields. Shared by the parent page and the staff page. --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    @isset($parents)
        <div class="form-group">
            <label for="parent">Parent / guardian <span class="req">*</span></label>
            <select id="parent" name="parent" class="input @error('parent') is-invalid @enderror">
                <option value="">Choose the parent…</option>
                @foreach ($parents as $p)
                    <option value="{{ $p->pID }}" {{ (string) old('parent', $child->pID) === (string) $p->pID ? 'selected' : '' }}>{{ $p->pName }}</option>
                @endforeach
            </select>
            @error('parent') <div class="field-error">{{ $message }}</div> @enderror
        </div>
    @endisset

    <div class="form-group">
        <label for="photo">Profile picture</label>
        <div class="photo-preview">
            @if ($child->exists) @include('partials.avatar', ['child' => $child, 'size' => 'lg']) @endif
            <input id="photo" type="file" name="photo" accept="image/*" class="input @error('photo') is-invalid @enderror">
        </div>
        @error('photo') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    @include('partials.field', ['name' => 'name', 'label' => "Child's full name", 'icon' => 'user', 'value' => old('name', $child->cName), 'required' => true])

    <div class="grid grid-2" style="gap:0 14px">
        @include('partials.field', ['name' => 'dob', 'label' => 'Date of birth', 'type' => 'date', 'icon' => 'calendar',
            'value' => old('dob', $child->cDateOfBirth ? $child->cDateOfBirth->format('Y-m-d') : ''), 'required' => true, 'max' => date('Y-m-d')])
        <div class="form-group">
            <label for="gender">Gender <span class="req">*</span></label>
            <select id="gender" name="gender" class="input @error('gender') is-invalid @enderror">
                <option value="">Choose…</option>
                @foreach (['Male', 'Female'] as $g)
                    <option value="{{ $g }}" {{ old('gender', $child->cGender) === $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
            @error('gender') <div class="field-error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">{{ $child->exists ? 'Save changes' : 'Add child' }}</button>
        <a class="btn btn-outline" href="{{ $cancel }}">Cancel</a>
    </div>
</form>
