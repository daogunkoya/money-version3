<!-- resources/views/components/shared/submit-button.blade.php -->
@props([
    'label' => 'Submit',
    'createLabel' => 'Create',
    'updateLabel' => 'Update',
    'model' => null,
    'class' => 'btn btn-primary w-100',
    'icon' => null,
    'iconPosition' => 'before' // 'before' or 'after'
])

<button type="submit" class="{{ $class }}" {{ $attributes }}>
    @if($icon && $iconPosition === 'before')
        <i class="{{ $icon }}"></i>
    @endif
    
    {{ $label }}
    
    @if($icon && $iconPosition === 'after')
        <i class="{{ $icon }}"></i>
    @endif
</button>