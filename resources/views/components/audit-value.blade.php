@props([
    'field',
    'value' => null,
])

@php
    $translations = [

        'role' => [
            'admin' => 'Administrador',
            'health_professional' => 'Profissional de saúde',
        ],

        'type' => [
            'hospital' => 'Hospital',
            'ubs' => 'UBS',
            'upa' => 'UPA',
            'other' => 'Outro',
        ],

        'category' => [
            'medication' => 'Medicamento',
            'food' => 'Alimento',
            'environmental' => 'Ambiental',
            'latex' => 'Látex',
            'other' => 'Outra',
        ],

        'reaction_type' => [
            'allergy' => 'Alergia',
            'intolerance' => 'Intolerância',
            'other_adverse_reaction' => 'Outra reação adversa',
        ],

        'severity' => [
            'mild' => 'Leve',
            'moderate' => 'Moderada',
            'severe' => 'Grave',
            'unknown' => 'Desconhecida',
        ],

        'confirmation' => [
            'confirmed' => 'Confirmada',
            'suspected' => 'Suspeita',
            'unconfirmed' => 'Não confirmada',
        ],

        'source' => [
            'patient' => 'Paciente',
            'family' => 'Familiar',
            'clinical_document' => 'Documento clínico',
        ],

        'allergy_status' => [
            'registered' => 'Alergias registradas',
            'unknown' => 'Histórico desconhecido',
            'no_known_allergies' => 'Sem alergias conhecidas',
            'not_investigated' => 'Não investigado',
        ],

    ];

    $dateFields = [
        'created_at',
        'updated_at',
        'deleted_at',
        'allergy_status_updated_at',
    ];
@endphp

@if (is_null($value) || $value === '')

    <span class="italic text-muted">
        Não informado
    </span>

@elseif ($field === 'is_active')

    {{ in_array($value, [true, 1, '1', 'true'], true)
        ? 'Ativo'
        : 'Inativo' }}

@elseif (is_bool($value))

    {{ $value ? 'Sim' : 'Não' }}

@elseif (is_array($value))

    <span class="text-muted">
        Informação estruturada
    </span>

@elseif ($field === 'birth_date')

    {{ \Carbon\Carbon::parse($value)->format('d/m/Y') }}

@elseif (in_array($field, $dateFields, true))

    {{ \Carbon\Carbon::parse($value, 'UTC')
        ->timezone('America/Araguaina')
        ->format('d/m/Y H:i:s') }}

@else

    <span class="whitespace-pre-line break-words">{{ $translations[$field][$value] ?? $value }}</span>

@endif