@props(['record'])

@php

    $categories = [
        'medication' => 'Medicamento',
        'food' => 'Alimento',
        'environmental' => 'Ambiental',
        'latex' => 'Látex',
        'other' => 'Outra',
    ];

    $reactionTypes = [
        'allergy' => 'Alergia',
        'intolerance' => 'Intolerância',
        'other_adverse_reaction' => 'Outra reação adversa',
    ];

    $severities = [
        'mild' => [
            'label' => 'Leve',
            'class' => 'bg-slate-100 text-slate-700',
        ],
        'moderate' => [
            'label' => 'Moderada',
            'class' => 'bg-amber-100 text-amber-800',
        ],
        'severe' => [
            'label' => 'Grave',
            'class' => 'bg-red-100 text-red-800',
        ],
        'unknown' => [
            'label' => 'Desconhecida',
            'class' => 'bg-slate-100 text-slate-600',
        ],
    ];

    $confirmations = [
        'confirmed' => 'Confirmada',
        'suspected' => 'Suspeita',
        'unconfirmed' => 'Não confirmada',
    ];

    $sources = [
        'patient' => 'Paciente',
        'family' => 'Familiar',
        'clinical_document' => 'Documento clínico',
    ];

    $severity = $severities[$record->severity]
        ?? $severities['unknown'];

@endphp

<div class="rounded-lg border border-border bg-white">

    {{-- Identificação da substância --}}

    <div class="flex flex-wrap items-start
                justify-between gap-3 p-5">

        <div>

            <h3 class="text-lg font-semibold text-heading">

                {{ $record->substance?->name
                    ?? 'Substância indisponível' }}

            </h3>

            <p class="mt-1 text-sm text-muted">

                {{ $categories[$record->substance?->category]
                    ?? 'Não informada' }}

                •

                {{ $reactionTypes[$record->reaction_type]
                    ?? 'Não informado' }}

            </p>

            @if ($record->substance?->trashed())

                <p class="mt-2 text-xs text-amber-700">

                    Substância inativada no catálogo.

                </p>

            @endif

        </div>

        <div class="flex flex-wrap gap-2">

            <span class="rounded-md px-2.5 py-1
                         text-xs font-medium
                         {{ $severity['class'] }}">

                {{ $severity['label'] }}

            </span>

            <span class="rounded-md bg-blue-50
                         px-2.5 py-1 text-xs
                         font-medium text-blue-700">

                {{ $confirmations[$record->confirmation]
                    ?? 'Não informada' }}

            </span>

        </div>

    </div>


    {{-- Informações clínicas --}}

    <div class="space-y-5 border-t
                border-border p-5">

        <div>

            <h4 class="text-sm font-semibold text-heading">

                Manifestações clínicas

            </h4>

            <p class="mt-2 whitespace-pre-line
                      break-words text-sm text-slate-600">

                {{ $record->manifestations }}

            </p>

        </div>

        @if ($record->notes)

            <div>

                <h4 class="text-sm font-semibold text-heading">

                    Observações

                </h4>

                <p class="mt-2 whitespace-pre-line
                          break-words text-sm text-slate-600">

                    {{ $record->notes }}

                </p>

            </div>

        @endif

        <div class="grid grid-cols-1 gap-4
                    sm:grid-cols-2">

            <div>

                <p class="text-xs text-muted">

                    Fonte da informação

                </p>

                <p class="mt-1 text-sm font-medium">

                    {{ $sources[$record->source]
                        ?? 'Não informada' }}

                </p>

            </div>

            <div>

                <p class="text-xs text-muted">

                    Registrado por

                </p>

                <p class="mt-1 text-sm font-medium">

                    {{ $record->createdBy?->name
                        ?? 'Não informado' }}

                </p>

            </div>

            <div>

                <p class="text-xs text-muted">

                    Data do registro

                </p>

                <p class="mt-1 text-sm font-medium">

                    {{ $record->created_at
                        ?->copy()
                        ->timezone('America/Araguaina')
                        ->format('d/m/Y H:i') }}

                </p>

            </div>

            <div>

                <p class="text-xs text-muted">

                    Última atualização por

                </p>

                <p class="mt-1 text-sm font-medium">

                    {{ $record->updatedBy?->name
                        ?? 'Não informado' }}

                </p>

            </div>

        </div>

    </div>

   {{-- Ações do registro clínico --}}

    <div class="flex flex-wrap items-center
                justify-end gap-3
                border-t border-border
                px-5 py-4">


        {{-- Botão de inativação --}}

        <x-allergy-record-deactivate :record="$record" />


        {{-- Botão de edição --}}

        <a
            href="{{ route(
                'patients.allergy-records.edit',
                [$record->patient_id, $record->id]
            ) }}"
            class="inline-flex items-center justify-center
                   gap-2 rounded-lg border border-blue-300
                   bg-blue-50 px-4 py-2.5 text-sm
                   font-medium text-blue-600
                   transition hover:bg-blue-100
                   hover:border-blue-400"
        >

            <x-icon name="edit" class="h-4 w-4" />

            Editar registro

        </a>

    </div>

</div>