<!-- resources/views/components/shared/file-upload.blade.php -->
@props([
    'name',
    'label',
    'value' => null,
    'placeholderImage' => 'http://placehold.it/400x400',
    'class' => '',
    'previewHeight' => '50'
])

<div class="form-group {{ $class }}">
    <label for="{{ $name }}">{{ $label }}</label>
    <input 
        type="file" 
        name="{{ $name }}" 
        id="{{ $name }}" 
        class="form-control @error($name) is-invalid @enderror"
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
    @if($value)
    <br/>
    <img 
        height="{{ $previewHeight }}" 
        src="{{ asset('images').'/'.$value }}" 
        alt="{{ $label }} preview"
        class="mt-2"
    >
    @else
    <br/>
    <img 
        height="{{ $previewHeight }}" 
        src="{{ $placeholderImage }}" 
        alt="Placeholder image"
        class="mt-2"
    >
    @endif
</div>