<!-- resources/views/components/shared/text-input.blade.php -->
@props([
    'name',
    'label',
    'id' => null,
    'value' => null,
    'type' => 'text',
    'required' => false,
    'minlength' => null,
    'maxlength' => null,
    'placeholder' => null,
    'disabled' => false,
    'readonly' => false,
    'class' => '',
    'labelClass' => 'form-label',
    'inputClass' => 'form-control',
    'errorClass' => 'invalid-feedback',
    'onFocus' => '',
  
])

<div class="{{ $class }}">
    @if($label)
        @if($required)
            <span class="text-danger">*</span>
        @endif
        <label for="{{ $id ?? $name }}" class="{{ $labelClass }}">
            {{ $label }}
           
            
        </label>
    @endif

    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $id ?? $name }}" 
        class="{{ $inputClass }} @error($name) is-invalid @enderror"
        value="{{ old($name, $value) }}"
      
        @if($required) required @endif
        @if($minlength) minlength="{{ $minlength }}" @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($disabled) disabled @endif
        @if($readonly) readonly @endif
         {{ $attributes->merge([]) }}
         @if($onFocus) onFocus="geolocate()" @endif
    >

    @error($name)
        <div class="{{ $errorClass }}">{{ $message }}</div>
    @enderror
</div>