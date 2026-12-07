<x-app-layout>

    <x-page-header
        title="Detalhes da auditoria"
        description="Consulte as informações e alterações da operação registrada."
    >

        <x-slot name="actions">

            <a
                href="{{ route('audit-logs.index') }}"
                class="btn-secondary"
            >

                <x-icon name="arrow-left" />

                Voltar

            </a>

        </x-slot>

    </x-page-header>


    @php

        $entities = [
            \App\Models\User::class => 'Usuário',
            \App\Models\Patient::class => 'Paciente',
            \App\Models\HealthUnit::class => 'Unidade de saúde',
            \App\Models\Substance::class => 'Substância',
            \App\Models\AllergyRecord::class => 'Registro de alergia',
        ];

        $fieldLabels = [

            'id' => 'Identificador',
            'name' => 'Nome',
            'email' => 'E-mail',
            'role' => 'Perfil de acesso',
            'type' => 'Tipo de unidade',
            'city' => 'Município',

            'health_unit_id' => 'Unidade de saúde (ID)',
            'professional_registry' => 'Registro profissional',
            'is_active' => 'Situação do usuário',
            'password_changed' => 'Senha alterada',

            'cns' => 'Cartão Nacional de Saúde',
            'cpf' => 'CPF',
            'birth_date' => 'Data de nascimento',
            'reference_unit_id' => 'Unidade de referência (ID)',

            'allergy_status' => 'Situação do histórico de alergias',
            'allergy_status_updated_by' => 'Responsável pela investigação (ID)',
            'allergy_status_updated_at' => 'Data da investigação',

            'category' => 'Categoria',
            'description' => 'Descrição',

            'patient_id' => 'Paciente (ID)',
            'substance_id' => 'Substância (ID)',
            'reaction_type' => 'Tipo de reação',
            'manifestations' => 'Manifestações clínicas',
            'severity' => 'Gravidade',
            'confirmation' => 'Confirmação',
            'source' => 'Fonte da informação',
            'notes' => 'Observações',

            'created_by' => 'Cadastrado por (ID)',
            'updated_by' => 'Atualizado por (ID)',
            'created_at' => 'Data do cadastro',
            'updated_at' => 'Data da atualização',
            'deleted_at' => 'Data da inativação',
            'deletion_reason' => 'Motivo da inativação',

        ];

        // Somente campos conhecidos podem ser exibidos.

        $allowedFields = array_keys($fieldLabels);

        $oldValues = \Illuminate\Support\Arr::only(
            $auditLog->old_values ?? [],
            $allowedFields
        );

        $newValues = \Illuminate\Support\Arr::only(
            $auditLog->new_values ?? [],
            $allowedFields
        );

        $fields = array_values(array_unique(array_merge(
            array_keys($oldValues),
            array_keys($newValues)
        )));

    @endphp


    <div class="space-y-6">


        {{-- Informações da operação --}}

        <div class="app-card">

            <div class="card-header">

                <div class="flex flex-wrap items-center
                            justify-between gap-4">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 shrink-0
                                    items-center justify-center
                                    rounded-lg bg-primary-50
                                    text-primary">

                            <x-icon name="clipboard" />

                        </div>

                        <div>

                            <h2 class="font-semibold text-heading">

                                Registro de auditoria
                                #{{ $auditLog->id }}

                            </h2>

                            <p class="mt-1 text-sm text-muted">

                                Informações da operação

                            </p>

                        </div>

                    </div>

                    <x-audit-action :action="$auditLog->action" />

                </div>

            </div>


            <div class="card-body">

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>

                        <p class="text-xs font-medium text-muted">
                            Responsável
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            {{ $auditLog->user?->name
                                ?? 'Usuário não identificado' }}

                        </p>

                        @if ($auditLog->user && !$auditLog->user->is_active)

                            <p class="mt-1 text-xs text-red-600">
                                Usuário inativo
                            </p>

                        @endif

                    </div>


                    <div>

                        <p class="text-xs font-medium text-muted">
                            Data e hora
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            {{ $auditLog->created_at
                                ->timezone('America/Araguaina')
                                ->format('d/m/Y \à\s H:i:s') }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs font-medium text-muted">
                            Entidade
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            {{ $entities[$auditLog->auditable_type]
                                ?? 'Outra entidade' }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs font-medium text-muted">
                            Identificador do registro
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            #{{ $auditLog->auditable_id }}

                        </p>

                    </div>


                    <div>

                        <p class="text-xs font-medium text-muted">
                            Paciente vinculado
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            {{ $auditLog->patient?->name
                                ?? 'Não se aplica' }}

                        </p>

                        @if ($auditLog->patient)

                            <p class="mt-1 text-xs text-muted">

                                Registro #{{ $auditLog->patient->id }}

                                @if ($auditLog->patient->trashed())
                                    • Inativo
                                @endif

                            </p>

                        @endif

                    </div>


                    <div>

                        <p class="text-xs font-medium text-muted">
                            Endereço IP
                        </p>

                        <p class="mt-1 text-sm font-medium text-heading">

                            {{ $auditLog->ip_address
                                ?? 'Não informado' }}

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- Alterações realizadas --}}

        <div class="app-card">

            <div class="card-header">

                <h2 class="font-semibold text-heading">

                    {{ $auditLog->action === 'created'
                        ? 'Informações cadastradas'
                        : 'Alterações realizadas' }}

                </h2>

                <p class="mt-1 text-sm text-muted">

                    Informações registradas no momento da operação.

                </p>

            </div>


            <div class="card-body space-y-5">

                @if ($auditLog->action === 'viewed')

                    <div class="rounded-lg border border-blue-200
                                bg-blue-50 p-4">

                        <div class="flex items-start gap-3">

                            <x-icon
                                name="eye"
                                class="shrink-0 text-blue-600"
                            />

                            <div>

                                <h3 class="text-sm font-semibold
                                           text-blue-800">

                                    Operação de consulta

                                </h3>

                                <p class="mt-2 text-sm text-blue-700">

                                    O usuário consultou o registro.
                                    Nenhuma alteração foi realizada
                                    nesta operação.

                                </p>

                            </div>

                        </div>

                    </div>

                @elseif (empty($fields))

                    <div class="py-6 text-center">

                        <p class="text-sm text-muted">

                            Não existem valores disponíveis
                            para exibição nesta operação.

                        </p>

                    </div>

                @else

                    @foreach ($fields as $field)

                        <div class="border-b border-border pb-5
                                    last:border-0 last:pb-0">

                            <h3 class="mb-3 text-sm font-semibold
                                       text-heading">

                                {{ $fieldLabels[$field] }}

                            </h3>


                            @if ($auditLog->action === 'created')

                                <div class="rounded-lg border
                                            border-emerald-200
                                            bg-emerald-50 p-4">

                                    <p class="mb-2 text-xs font-semibold
                                              text-emerald-700">

                                        Valor cadastrado

                                    </p>

                                    <div class="whitespace-normal
                                                break-words text-sm
                                                text-emerald-900">

                                        <x-audit-value
                                            :field="$field"
                                            :value="$newValues[$field] ?? null"
                                        />

                                    </div>

                                </div>

                            @else

                                <div class="grid grid-cols-1 gap-3
                                            sm:grid-cols-2">


                                    {{-- Valor anterior --}}

                                    <div class="rounded-lg border
                                                border-red-200
                                                bg-red-50 p-4">

                                        <p class="mb-2 text-xs
                                                  font-semibold text-red-700">

                                            Valor anterior

                                        </p>

                                        <div class="whitespace-normal
                                                    break-words text-sm
                                                    text-red-900">

                                            @if (array_key_exists($field, $oldValues))

                                                <x-audit-value
                                                    :field="$field"
                                                    :value="$oldValues[$field]"
                                                />

                                            @else

                                                <span class="italic">
                                                    Não registrado
                                                </span>

                                            @endif

                                        </div>

                                    </div>


                                    {{-- Novo valor --}}

                                    <div class="rounded-lg border
                                                border-emerald-200
                                                bg-emerald-50 p-4">

                                        <p class="mb-2 text-xs
                                                  font-semibold
                                                  text-emerald-700">

                                            Novo valor

                                        </p>

                                        <div class="whitespace-normal
                                                    break-words text-sm
                                                    text-emerald-900">

                                            @if (array_key_exists($field, $newValues))

                                                <x-audit-value
                                                    :field="$field"
                                                    :value="$newValues[$field]"
                                                />

                                            @else

                                                <span class="italic">
                                                    Não registrado
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            @endif

                        </div>

                    @endforeach

                @endif

            </div>

        </div>


        {{-- Aviso de segurança --}}

        <div class="rounded-lg border border-blue-200
                    bg-blue-50 p-4">

            <div class="flex items-start gap-3">

                <x-icon
                    name="lock"
                    class="mt-0.5 shrink-0 text-blue-600"
                />

                <div class="text-sm text-blue-800">

                    <h3 class="font-semibold">

                        Segurança e rastreabilidade

                    </h3>

                    <p class="mt-2 leading-relaxed">

                        As informações desta página são destinadas
                        exclusivamente à consulta. Os registros
                        de auditoria não podem ser editados ou
                        excluídos por esta interface.

                    </p>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>