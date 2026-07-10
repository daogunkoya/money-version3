
@props([
    'name' => null,
    'label',
    'id' => null,
    'required' => false,
    'labelClass' => 'form-label'
])
@if($label)
    <label for="{{ $id ?? $name }}" class="{{ $labelClass }}">
        @if($required)
            <span class="text-danger">*</span>
        @endif
        {{ $label }}
    </label>
@endif
