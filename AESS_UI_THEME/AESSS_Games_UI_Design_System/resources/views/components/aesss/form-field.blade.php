@props(['label', 'name', 'type' => 'text', 'required' => false, 'hint' => null])

<div class="aesss-form-field">
    <label for="{{ $name }}">{{ $label }} @if($required)<span class="aesss-required">*</span>@endif</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if($required) required @endif
        {{ $attributes }}
    >
    @if($hint)<small class="aesss-field-hint">{{ $hint }}</small>@endif
    @error($name)<small class="aesss-field-error">{{ $message }}</small>@enderror
</div>
