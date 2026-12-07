<x-app-layout>

    @php

        $historyState = $patient->allergyRecords->isNotEmpty()
            ? 'registered'
            : $patient->allergy_status;

        $historyDescriptions = [

            'registered' =>
                'O paciente possui registros ativos de alergias
                ou reações adversas. Consulte as informações
                clínicas antes de realizar procedimentos.',

            'no_known_allergies' =>
                'O histórico foi investigado e não foram
                identificadas alergias conhecidas.',

            'unknown' =>
                'Não foi possível obter informações suficientes
                sobre o histórico de alergias do paciente.',

            'not_investigated' =>
                'O histórico de alergias ainda não foi
                investigado.',

        ];

        $historyColors = [

            'registered' =>
                'border-red-200 bg-red-50 text-red-800',

            'no_known_allergies' =>
                'border-emerald-200 bg-emerald-50 text-emerald-800',

            'unknown' =>
                'border-amber-200 bg-amber-50 text-amber-800',

            'not_investigated' =>
                'border-slate-200 bg-slate-50 text-slate-700',

        ];

    @endphp


    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Perfil do paciente"
        description="Identificação e histórico de alergias."
    >

        <x-slot name="actions">

            <a
                href="{{ route('patients.index') }}"
                class="btn-secondary"
            >

                <x-icon name="arrow-left" />

                Voltar

            </a>

            <a
                href="{{ route('patients.edit', $patient) }}"
                class="btn-primary"
            >

                <x-icon name="edit" />

                Editar paciente

            </a>

        </x-slot>

    </x-page-header>


    <div class="space-y-6">


        {{-- 1. Identificação do paciente --}}

        <div class="app-card">

            <div class="card-body">

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14
                                shrink-0 items-center
                                justify-center rounded-full
                                bg-primary-50 text-primary">

                        <x-icon
                            name="users"
                            class="h-7 w-7"
                        />

                    </div>

                    <div>

                        <h2 class="break-words text-xl
                                   font-semibold text-heading">

                            {{ $patient->name }}

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Identificação do paciente

                        </p>

                    </div>

                </div>


                <div class="mt-6 grid grid-cols-1
                            gap-6 border-t border-border
                            pt-6 sm:grid-cols-2
                            xl:grid-cols-4">

                    <div>

                        <p class="text-xs text-muted">

                            CNS

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->cns }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs text-muted">

                            CPF

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->cpf
                                ?? 'Não informado' }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs text-muted">

                            Data de nascimento

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->birth_date
                                ?->format('d/m/Y') }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs text-muted">

                            Unidade de referência

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->referenceUnit?->name
                                ?? 'Não informada' }}

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- 2. Situação do histórico de alergias --}}

        <div class="app-card">

            <div class="card-header">

                <h2 class="font-semibold text-heading">

                    Situação do histórico de alergias

                </h2>

            </div>

            <div class="card-body space-y-4">

                <div class="rounded-lg border p-4
                            {{ $historyColors[$historyState]
                                ?? $historyColors['not_investigated'] }}">

                    <x-allergy-status
                        :status="$historyState"
                    />

                    <p class="mt-3 text-sm leading-relaxed">

                        {{ $historyDescriptions[$historyState]
                            ?? $historyDescriptions['not_investigated'] }}

                    </p>

                </div>


                {{-- Última atualização da investigação --}}

                <div class="text-xs text-muted">

                    @if ($patient->allergy_status_updated_at)

                        Resultado da investigação atualizado em

                        {{ $patient->allergy_status_updated_at
                            ->copy()
                            ->timezone('America/Araguaina')
                            ->format('d/m/Y H:i') }}

                        por

                        {{ $patient->allergyStatusUpdatedBy?->name
                            ?? 'Usuário não informado' }}.

                    @else

                        Nenhuma atualização do resultado
                        da investigação registrada.

                    @endif

                </div>


                {{-- Formulário de investigação --}}

                @if ($patient->allergyRecords->isEmpty())

                    <form
                        method="POST"
                        action="{{ route(
                            'patients.allergy-status.update',
                            $patient
                        ) }}"
                        class="space-y-4 border-t
                               border-border pt-4"
                    >

                        @csrf

                        @method('PATCH')

                        <div>

                            <x-input-label
                                for="allergy_status"
                                value="Resultado da investigação"
                                :required="true"
                            />

                            <select
                                id="allergy_status"
                                name="allergy_status"
                                class="block w-full rounded-lg
                                       border-slate-300 text-sm
                                       shadow-sm
                                       focus:border-primary-500
                                       focus:ring-primary-500
                                       sm:max-w-md"
                                required
                            >

                                <option value="">

                                    Selecione o resultado

                                </option>

                                <option
                                    value="no_known_allergies"
                                    @selected(
                                        old('allergy_status')
                                            === 'no_known_allergies'
                                    )
                                >

                                    Sem alergias conhecidas

                                </option>

                                <option
                                    value="unknown"
                                    @selected(
                                        old('allergy_status')
                                            === 'unknown'
                                    )
                                >

                                    Histórico desconhecido

                                </option>

                            </select>

                            <x-input-error
                                :messages="$errors->get(
                                    'allergy_status'
                                )"
                            />

                            <p class="form-help">

                                Informe o resultado somente
                                após a investigação do
                                histórico do paciente.

                            </p>

                        </div>

                        <x-primary-button type="submit">

                            <x-icon name="check" />

                            Salvar resultado

                        </x-primary-button>

                    </form>

                @else

                    <p class="text-sm text-muted">

                        A situação do histórico é determinada
                        automaticamente pelos registros
                        ativos de alergias.

                    </p>

                @endif

            </div>

        </div>


        {{-- 3. Registros clínicos de alergias --}}

        <div class="app-card">

            <div class="card-header">

                <div class="flex flex-wrap items-center
                            justify-between gap-3">

                    <div>

                        <h2 class="font-semibold text-heading">

                            Registros de alergias

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            {{ $patient->allergyRecords->count() }}
                            registro(s) ativo(s).

                        </p>

                    </div>

                    {{-- Botão temporariamente desabilitado --}}

                    <a
                        href="{{ route(
                            'patients.allergy-records.create',
                            $patient
                        ) }}"
                        class="btn-primary"
                    >

                        <x-icon name="plus" />

                        Registrar alergia

                    </a>

                </div>

            </div>


            <div class="card-body">

                @forelse ($patient->allergyRecords as $record)

                    <div class="mb-4 last:mb-0">

                        <x-allergy-record-card
                            :record="$record"
                        />

                    </div>

                @empty

                    <div class="px-4 py-10 text-center">

                        <div class="mx-auto mb-4 flex
                                    h-14 w-14 items-center
                                    justify-center rounded-full
                                    bg-slate-100 text-slate-500">

                            <x-icon
                                name="clipboard"
                                class="h-7 w-7"
                            />

                        </div>

                        <h3 class="font-semibold text-heading">

                            Nenhuma alergia registrada

                        </h3>

                        <p class="mx-auto mt-2 max-w-md
                                  text-sm text-muted">

                            A ausência de registros não
                            significa que o paciente não
                            possui alergias.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>


        {{-- 4. Rastreabilidade cadastral --}}

        <div class="app-card">

            <div class="card-header">

                <h2 class="font-semibold text-heading">

                    Informações do registro

                </h2>

            </div>

            <div class="card-body">

                <div class="grid grid-cols-1
                            gap-6 sm:grid-cols-2">

                    <div>

                        <p class="text-xs text-muted">

                            Cadastrado por

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->createdBy?->name
                                ?? 'Não informado' }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs text-muted">

                            Data do cadastro

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->created_at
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

                            {{ $patient->updatedBy?->name
                                ?? 'Não informado' }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs text-muted">

                            Última atualização do registro

                        </p>

                        <p class="mt-1 text-sm font-medium">

                            {{ $patient->updated_at
                                ?->copy()
                                ->timezone('America/Araguaina')
                                ->format('d/m/Y H:i') }}

                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- 5. Gerenciamento do paciente --}}

        @include('patients.partials.deactivate')

    </div>

</x-app-layout>