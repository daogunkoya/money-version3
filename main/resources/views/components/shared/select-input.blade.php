<!-- resources/views/components/shared/select-field.blade.php -->
@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'defaultOption' => '-- Select --',
    'class' => 'form-control',
    'required' => false,
    'disabled' => false,
    'label',
    'id' => null,
    'required' => false,
    'labelClass' => 'form-label',
    'inputClass' => 'form-control',
    'errorClass' => 'invalid-feedback'
])

  @if($label)
        <x-shared.label :name="$name" :label="$label" :required="$required" :labelClass="$labelClass" />
    @endif

<select 
    name="{{ $name }}" 
    id="{{ $id ?? $name }}" 
    class="{{ $class }} @error($name) is-invalid @enderror"
    @if($required) required @endif
    @if($disabled) disabled @endif
>
    @if($defaultOption)
        <option value="">{{ $defaultOption }}</option>
    @endif
    
    @foreach($options as $value => $label)
        <option 
            value="{{ $value }}" 
            {{ old($name, $selected) == $value ? 'selected' : '' }}
        >
            {{ $label }}
        </option>
    @endforeach
</select>

@error($name)
    <div class="invalid-feedback">{{ $message }}</div>
@enderror