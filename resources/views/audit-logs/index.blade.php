<x-app-layout>

    <x-page-header
        title="Auditoria"
        description="Consulte o histórico de operações realizadas no AlergTO."
    />

    @php
        $entities = [
            \App\Models\User::class => 'Usuário',
            \App\Models\Patient::class => 'Paciente',
            \App\Models\HealthUnit::class => 'Unidade de saúde',
            \App\Models\Substance::class => 'Substância',
            \App\Models\AllergyRecord::class => 'Registro de alergia',
        ];
    @endphp

    <div class="space-y-6">

        {{-- Filtros de pesquisa --}}

        <div class="app-card">

            <div class="card-header">

                <h2 class="font-semibold text-heading">
                    Filtros de pesquisa
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Utilize os filtros para localizar operações específicas.
                </p>

            </div>

            <form
                method="GET"
                action="{{ route('audit-logs.index') }}"
                class="card-body space-y-6"
            >

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Responsável --}}

                    <div>

                        <x-input-label
                            for="user_id"
                            value="Responsável"
                        />

                        <select
                            id="user_id"
                            name="user_id"
                            class="mt-1 block w-full rounded-lg
                                   border-slate-300 text-sm
                                   shadow-sm focus:border-blue-500
                                   focus:ring-blue-500"
                        >

                            <option value="">
                                Todos os usuários
                            </option>

                            @foreach ($users as $user)

                                <option
                                    value="{{ $user->id }}"
                                    @selected(
                                        (string) old('user_id', $filters['user_id'] ?? '')
                                        === (string) $user->id
                                    )
                                >

                                    {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                        <x-input-error
                            :messages="$errors->get('user_id')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Operação --}}

                    <div>

                        <x-input-label
                            for="action"
                            value="Tipo de operação"
                        />

                        <select
                            id="action"
                            name="action"
                            class="mt-1 block w-full rounded-lg
                                   border-slate-300 text-sm
                                   shadow-sm focus:border-blue-500
                                   focus:ring-blue-500"
                        >

                            <option value="">
                                Todas as operações
                            </option>

                            @foreach ([
                                'viewed' => 'Consulta',
                                'created' => 'Cadastro',
                                'updated' => 'Atualização',
                                'deactivated' => 'Inativação',
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(
                                        old('action', $filters['action'] ?? '')
                                        === $value
                                    )
                                >

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        <x-input-error
                            :messages="$errors->get('action')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Data inicial --}}

                    <div>

                        <x-input-label
                            for="start_date"
                            value="Data inicial"
                        />

                        <x-text-input
                            id="start_date"
                            name="start_date"
                            type="date"
                            class="mt-1 block w-full"
                            :value="old('start_date', $filters['start_date'] ?? '')"
                        />

                        <x-input-error
                            :messages="$errors->get('start_date')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Data final --}}

                    <div>

                        <x-input-label
                            for="end_date"
                            value="Data final"
                        />

                        <x-text-input
                            id="end_date"
                            name="end_date"
                            type="date"
                            class="mt-1 block w-full"
                            :value="old('end_date', $filters['end_date'] ?? '')"
                        />

                        <x-input-error
                            :messages="$errors->get('end_date')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Paciente --}}

                    <div class="md:col-span-2">

                        <x-input-label
                            for="patient_id"
                            value="Identificador do paciente"
                        />

                        <x-text-input
                            id="patient_id"
                            name="patient_id"
                            type="number"
                            min="1"
                            class="mt-1 block w-full"
                            placeholder="Informe o ID do paciente"
                            :value="old('patient_id', $filters['patient_id'] ?? '')"
                        />

                        <p class="form-help mt-2">
                            Informe o identificador interno do paciente
                            para consultar suas operações.
                        </p>

                        <x-input-error
                            :messages="$errors->get('patient_id')"
                            class="mt-2"
                        />

                        @if ($selectedPatient)

                            <div class="mt-3 rounded-lg border
                                        border-blue-200 bg-blue-50 p-3">

                                <p class="text-sm text-blue-800">

                                    <strong>Paciente selecionado:</strong>

                                    {{ $selectedPatient->name }}

                                    @if ($selectedPatient->trashed())
                                        (Inativo)
                                    @endif

                                </p>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- Ações da pesquisa --}}

                <div class="flex flex-wrap justify-end gap-3
                            border-t border-border pt-5">

                    <a
                        href="{{ route('audit-logs.index') }}"
                        class="btn-secondary"
                    >
                        Limpar filtros
                    </a>

                    <x-primary-button type="submit">

                        <x-icon name="search" />

                        Pesquisar

                    </x-primary-button>

                </div>

            </form>

        </div>


        {{-- Histórico de operações --}}

        <div class="app-card overflow-hidden">

            <div class="card-header">

                <h2 class="font-semibold text-heading">
                    Histórico de operações
                </h2>

                <p class="mt-1 text-sm text-muted">

                    {{ $auditLogs->total() }}
                    registro(s) de auditoria encontrado(s).

                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-border bg-slate-50">

                        <tr>

                            <th class="px-5 py-3 font-medium text-muted">
                                Data e hora
                            </th>

                            <th class="px-5 py-3 font-medium text-muted">
                                Responsável
                            </th>

                            <th class="px-5 py-3 font-medium text-muted">
                                Operação
                            </th>

                            <th class="px-5 py-3 font-medium text-muted">
                                Entidade
                            </th>

                            <th class="px-5 py-3 text-right font-medium text-muted">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($auditLogs as $log)

                            <tr class="hover:bg-slate-50">

                                {{-- Data e hora --}}

                                <td class="whitespace-nowrap px-5 py-4">

                                    <p class="font-medium text-heading">

                                        {{ $log->created_at
                                            ->timezone('America/Araguaina')
                                            ->format('d/m/Y') }}

                                    </p>

                                    <p class="mt-1 text-xs text-muted">

                                        {{ $log->created_at
                                            ->timezone('America/Araguaina')
                                            ->format('H:i:s') }}

                                    </p>

                                </td>


                                {{-- Responsável --}}

                                <td class="px-5 py-4">

                                    <p class="font-medium text-heading">

                                        {{ $log->user?->name
                                            ?? 'Usuário não identificado' }}

                                    </p>

                                    @if ($log->user && !$log->user->is_active)

                                        <p class="mt-1 text-xs text-red-600">
                                            Usuário inativo
                                        </p>

                                    @endif

                                </td>


                                {{-- Operação --}}

                                <td class="whitespace-nowrap px-5 py-4">

                                    <x-audit-action :action="$log->action" />

                                </td>


                                {{-- Entidade --}}

                                <td class="px-5 py-4">

                                    <p class="font-medium text-heading">

                                        {{ $entities[$log->auditable_type]
                                            ?? class_basename($log->auditable_type) }}

                                    </p>

                                    <p class="mt-1 text-xs text-muted">

                                        Registro #{{ $log->auditable_id }}

                                    </p>

                                </td>


                                {{-- Visualização detalhada --}}

                                <td class="px-5 py-4 text-right">

                                    <a
                                        href="{{ route('audit-logs.show', $log) }}"
                                        title="Visualizar detalhes"
                                        aria-label="Visualizar detalhes da auditoria {{ $log->id }}"
                                        class="inline-flex items-center
                                            justify-center rounded-lg
                                            border border-blue-300
                                            bg-blue-50 p-2
                                            text-blue-600 transition
                                            hover:border-blue-400
                                            hover:bg-blue-100"
                                    >

                                        <x-icon
                                            name="eye"
                                            class="h-4 w-4"
                                        />

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-6 py-12 text-center">

                                    <div class="mx-auto mb-4 flex h-12 w-12
                                                items-center justify-center
                                                rounded-full bg-slate-100
                                                text-slate-500">

                                        <x-icon name="clipboard" />

                                    </div>

                                    <h3 class="font-semibold text-heading">

                                        Nenhum registro encontrado

                                    </h3>

                                    <p class="mt-2 text-sm text-muted">

                                        Não foram encontradas operações
                                        para os filtros informados.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Paginação --}}

            @if ($auditLogs->hasPages())

                <div class="border-t border-border px-5 py-4">

                    {{ $auditLogs->links() }}

                </div>

            @endif

        </div>


        {{-- Aviso de segurança --}}

        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">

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

                        Os registros de auditoria são destinados
                        à consulta e à rastreabilidade das operações
                        realizadas no sistema. Não é permitida sua
                        edição ou exclusão por esta interface.

                    </p>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>