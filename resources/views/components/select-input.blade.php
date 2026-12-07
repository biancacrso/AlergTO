@props(['disabled' => false])

<select
    @disabled($disabled)
    {{ $attributes->class([
        'form-input',
        'disabled:cursor-not-allowed',
        'disabled:bg-slate-100',
    ]) }}
>
    {{ $slot }}
</select>