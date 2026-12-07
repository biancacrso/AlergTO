@props(['type' => 'button'])

<button
    type="{{ $type }}"
    {{ $attributes->class(['btn-secondary']) }}
>
    {{ $slot }}
</button>