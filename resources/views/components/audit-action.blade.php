@props(['action'])

@php
    $actions = [

        'viewed' => [
            'label' => 'Consulta',
            'color' => 'bg-blue-50 text-blue-700',
            'icon' => 'eye',
        ],

        'created' => [
            'label' => 'Cadastro',
            'color' => 'bg-emerald-100 text-emerald-700',
            'icon' => 'plus',
        ],

        'updated' => [
            'label' => 'Atualização',
            'color' => 'bg-amber-100 text-amber-800',
            'icon' => 'edit',
        ],

        'deactivated' => [
            'label' => 'Inativação',
            'color' => 'bg-red-100 text-red-700',
            'icon' => 'archive',
        ],

    ];

    $item = $actions[$action] ?? [
        'label' => 'Outra operação',
        'color' => 'bg-slate-100 text-slate-700',
        'icon' => 'info',
    ];
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-1.5
                    rounded-md px-2.5 py-1
                    text-xs font-medium ' . $item['color']
    ]) }}
>

    <x-icon
        :name="$item['icon']"
        class="h-3.5 w-3.5"
    />

    {{ $item['label'] }}

</span>