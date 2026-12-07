@props([
    'disabled' => false,
    'type' => 'text',
])

<input
    type="{{ $type }}"
    @disabled($disabled)
    {{ $attributes->class([
        'form-input',
        'disabled:cursor-not-allowed',
        'disabled:bg-slate-100',
    ]) }}
>