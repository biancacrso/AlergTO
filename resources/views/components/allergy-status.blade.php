@props(['status' => 'not_investigated'])

@php

    $statuses = [
        'registered' => [
            'label' => 'Alergias registradas',
            'class' => 'status-registered',
            'icon' => 'alert',
        ],

        'no_known_allergies' => [
            'label' => 'Sem alergias conhecidas',
            'class' => 'status-no-known',
            'icon' => 'check',
        ],

        'unknown' => [
            'label' => 'Histórico desconhecido',
            'class' => 'status-unknown',
            'icon' => 'help',
        ],

        'not_investigated' => [
            'label' => 'Não investigado',
            'class' => 'status-not-investigated',
            'icon' => 'clipboard',
        ],
    ];

    $current = $statuses[$status]
        ?? $statuses['not_investigated'];

@endphp

<span {{ $attributes->class([
    'status-badge',
    $current['class'],
]) }}>

    <x-icon
        :name="$current['icon']"
        class="h-4 w-4"
    />

    {{ $current['label'] }}

</span>