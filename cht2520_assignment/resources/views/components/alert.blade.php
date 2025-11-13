@props(['type' => 'info', 'message'])

<div class="alert {{ $type }}">
    {{ $message }}
</div>