@props(['includeMyUrl' => false])

<input type="hidden" name="user_id" id="user_id" value="{{ auth()->id() }}">
