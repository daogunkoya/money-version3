@props([
    'method' => 'POST',
    'action' => '',
    'enctype' => 'application/x-www-form-urlencoded',
    'class' => '',
])

<form 
    method="{{ $method !== 'GET' ? 'POST' : 'GET' }}" 
    action="{{ $action }}" 
    enctype="{{ $enctype }}"
    class="{{ $class }}"
>
    @if($method !== 'GET' && strtolower($method) !== 'post')
        @method($method)
    @endif

    @csrf

    {{ $slot }}
</form>
