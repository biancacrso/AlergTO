@props(['type'])

@php

    $types = [
        'hospital' => [
            'label' => 'Hospital',
            'class' => 'bg-blue-100 text-blue-800',
        ],

        'ubs' => [
            'label' => 'UBS',
            'class' => 'bg-emerald-100 text-emerald-800',
        ],

        'upa' => [
            'label' => 'UPA',
            'class' => 'bg-amber-100 text-amber-800',
        ],

        'other' => [
            'label' => 'Outra',
            'class' => 'bg-slate-100 text-slate-700',
        ],
    ];

    $item = $types[$type] ?? [
        'label' => 'Não identificado',
        'class' => 'bg-slate-100 text-slate-700',
    ];

@endphp

<span
    {{ $attributes->class([
        'inline-flex items-center rounded-md',
        'px-2.5 py-1 text-xs font-medium',
        $item['class']
    ]) }}
>
    {{ $item['label'] }}
</span>