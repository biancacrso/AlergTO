@props(['active'])

<span
    {{ $attributes->class([
        'inline-flex items-center gap-1.5',
        'rounded-md px-2.5 py-1',
        'text-xs font-medium',

        'bg-emerald-100 text-emerald-800' => $active,

        'bg-red-100 text-red-800' => !$active,
    ]) }}
>

    <span
        @class([
            'h-1.5 w-1.5 rounded-full',

            'bg-emerald-600' => $active,

            'bg-red-600' => !$active,
        ])
    ></span>

    {{ $active ? 'Ativo' : 'Inativo' }}

</span>