{{-- Reusable form field. Use: @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => ..., 'icon' => 'mail']) --}}
@php
    $type = $type ?? 'text';
    $fieldId = $id ?? ('f_' . $name);
@endphp
<div class="form-group">
    <label for="{{ $fieldId }}">{{ $label }} @if (! empty($required))<span class="req">*</span>@endif</label>
    <div class="input-wrap">
        @if (! empty($icon)) @include('partials.icon', ['name' => $icon]) @endif
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}"
               class="input @error($name) is-invalid @enderror"
               @if ($type !== 'password') value="{{ $value ?? '' }}" @endif
               placeholder="{{ $placeholder ?? '' }}"
               @if (! empty($required)) required @endif
               @if (! empty($max)) max="{{ $max }}" @endif
               autocomplete="{{ $autocomplete ?? 'on' }}"
               @if (empty($icon)) style="padding-left:14px" @endif>
        @if ($type === 'password')
            <button type="button" class="show-pass" onclick="var i=document.getElementById('{{ $fieldId }}'); i.type = i.type === 'password' ? 'text' : 'password'; this.textContent = i.type === 'password' ? 'Show' : 'Hide';">Show</button>
        @endif
    </div>
    @error($name) <div class="field-error">{{ $message }}</div> @enderror
</div>
