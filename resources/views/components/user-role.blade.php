@props(['role'])

@php

    $roles = [
        'admin' => [
            'label' => 'Administrador',
            'class' => 'bg-blue-100 text-blue-800',
        ],

        'health_professional' => [
            'label' => 'Profissional de saúde',
            'class' => 'bg-slate-100 text-slate-700',
        ],
    ];

    $item = $roles[$role] ?? [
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