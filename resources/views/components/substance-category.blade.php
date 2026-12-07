@props(['category'])

@php

    $categories = [

        'medication' => [
            'label' => 'Medicamento',
            'class' => 'bg-blue-100 text-blue-800',
        ],

        'food' => [
            'label' => 'Alimento',
            'class' => 'bg-amber-100 text-amber-800',
        ],

        'environmental' => [
            'label' => 'Ambiental',
            'class' => 'bg-emerald-100 text-emerald-800',
        ],

        'latex' => [
            'label' => 'Látex',
            'class' => 'bg-purple-100 text-purple-800',
        ],

        'other' => [
            'label' => 'Outra',
            'class' => 'bg-slate-100 text-slate-700',
        ],

    ];

    $item = $categories[$category] ?? $categories['other'];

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