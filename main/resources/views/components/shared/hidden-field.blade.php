<!-- components/shared/hidden-field.blade.php -->
@props(['name', 'value' => null, 'id' => null])

<input type="hidden" 
       name="{{ $name }}" 
       id="{{ $id ?? $name }}" 
       value="{{ $value ?? "" }}"> 