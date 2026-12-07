@props(['type' => 'submit'])

<button
    type="{{ $type }}"
    {{ $attributes->class(['btn-danger']) }}
>
    {{ $slot }}
</button>