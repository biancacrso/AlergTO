@props([
    'disabled' => false,
    'rows' => 4,
])

<textarea
    rows="{{ $rows }}"
    @disabled($disabled)
    {{ $attributes->class([
        'form-input',
        'resize-y',
        'disabled:cursor-not-allowed',
        'disabled:bg-slate-100',
    ]) }}
>{{ $slot }}</textarea>