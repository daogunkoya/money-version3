
@props([
    'name',
    'id' => null,
    'value' => null,
    'checked' => false,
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



    <input 
        type="checkbox" 
        name="{{ $name }}" 
        id="{{ $id ?? $name.'-'.$value }}"
        value="{{ $value }}"
        {{ old($name, $checked) ? 'checked' : '' }}
        {{ $attributes->class(['form-check-input']) }}
    >

    @if($label)
       
       <span style="margin-left: 2rem"> 
            <x-shared.label :name="$name" :label="$label" :required="$required" :labelClass="$labelClass" />
        </span>
    @endif

@error($name)
    <div class="invalid-feedback">{{ $message }}</div>
@enderror