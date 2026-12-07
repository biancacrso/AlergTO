<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Pacientes"
        description="Consulte e gerencie o histórico de alergias dos pacientes."
    >

        <x-slot name="actions">

            <a href="{{ route('patients.create') }}"
               class="btn-primary">

                <x-icon name="plus" />

                Novo paciente

            </a>

        </x-slot>

    </x-page-header>


    {{-- Formulário de pesquisa --}}

    <div class="app-card mb-6">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('patients.index') }}">

                <x-input-label
                    for="search"
                    value="Pesquisar paciente"
                />

                <div class="flex flex-col gap-3
                            sm:flex-row">

                    <div class="relative flex-1">

                        <div class="pointer-events-none
                                    absolute inset-y-0
                                    left-0 flex items-center
                                    pl-3 text-slate-400">

                            <x-icon name="search" />

                        </div>

                        <x-text-input
                            id="search"
                            name="search"
                            :value="$search"
                            placeholder="Informe o nome, CNS ou CPF"
                            class="pl-10"
                            maxlength="150"
                            autocomplete="off"
                        />

                    </div>

                    <x-primary-button>

                        <x-icon name="search" />

                        Pesquisar

                    </x-primary-button>

                    @if ($search !== '')

                        <a href="{{ route('patients.index') }}"
                           class="btn-secondary">

                            Limpar

                        </a>

                    @endif

                </div>

                <x-input-error
                    :messages="$errors->get('search')"
                />

                <p class="form-help">

                    Para pesquisar pelo CNS ou CPF,
                    informe somente os números.

                </p>

            </form>

        </div>

    </div>


    {{-- Resultados --}}

    @if ($search === '')

        {{-- Nenhuma pesquisa realizada --}}

        <div class="app-card">

            <div class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16
                            items-center justify-center
                            rounded-full bg-primary-50
                            text-primary">

                    <x-icon
                        name="search"
                        class="h-8 w-8"
                    />

                </div>

                <h2 class="text-lg font-semibold">

                    Pesquise um paciente

                </h2>

                <p class="mx-auto mt-2 max-w-md
                          text-sm text-muted">

                    Informe o nome, CNS ou CPF para
                    localizar o paciente e consultar
                    seu histórico de alergias.

                </p>

            </div>

        </div>

    @elseif ($patients->isEmpty())

        {{-- Nenhum paciente encontrado --}}

        <div class="app-card">

            <div class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16
                            items-center justify-center
                            rounded-full bg-slate-100
                            text-slate-500">

                    <x-icon
                        name="users"
                        class="h-8 w-8"
                    />

                </div>

                <h2 class="text-lg font-semibold">

                    Nenhum paciente encontrado

                </h2>

                <p class="mt-2 text-sm text-muted">

                    Confira os dados informados e
                    tente realizar uma nova pesquisa.

                </p>

                <div class="mt-6">

                    <a href="{{ route('patients.create') }}"
                       class="btn-primary">

                        <x-icon name="plus" />

                        Cadastrar paciente

                    </a>

                </div>

            </div>

        </div>

    @else

        {{-- Pacientes encontrados --}}

        <div class="app-card overflow-hidden">

            <div class="card-header">

                <h2 class="font-semibold">

                    Resultados da pesquisa

                </h2>

                <p class="mt-1 text-sm text-muted">

                    {{ $patients->total() }}
                    paciente(s) encontrado(s).

                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="app-table">

                    <thead>

                        <tr>

                            <th>Paciente</th>

                            <th>CNS</th>

                            <th>Nascimento</th>

                            <th>Unidade de referência</th>

                            <th>Histórico de alergias</th>

                            <th>Ações</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($patients as $patient)

                            <tr>

                                {{-- Nome --}}

                                <td>

                                    <span class="font-medium
                                                 text-heading">

                                        {{ $patient->name }}

                                    </span>

                                </td>


                                {{-- CNS --}}

                                <td class="whitespace-nowrap
                                           text-slate-600">

                                    {{ $patient->cns }}

                                </td>


                                {{-- Data de nascimento --}}

                                <td class="whitespace-nowrap
                                           text-slate-600">

                                    {{ $patient->birth_date
                                        ?->format('d/m/Y')
                                        ?? 'Não informado' }}

                                </td>


                                {{-- Unidade --}}

                                <td class="text-slate-600">

                                    {{ $patient->referenceUnit
                                        ?->name
                                        ?? 'Não informada' }}

                                </td>


                                {{-- Histórico de alergias --}}

                                <td class="whitespace-nowrap">

                                    <x-allergy-status
                                        :status="$patient->allergy_records_count > 0
                                            ? 'registered'
                                            : $patient->allergy_status"
                                    />

                                </td>


                                {{-- Ações --}}

                                <td>

                                    <a
                                        href="{{ route(
                                            'patients.show',
                                            $patient
                                        ) }}"

                                        class="inline-flex
                                               items-center
                                               gap-2 text-sm
                                               font-medium
                                               text-primary
                                               hover:text-primary-800"
                                    >

                                        <x-icon
                                            name="eye"
                                            class="h-4 w-4"
                                        />

                                        Abrir

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Paginação --}}

            @if ($patients->hasPages())

                <div class="border-t border-border
                            px-6 py-4">

                    {{ $patients->links() }}

                </div>

            @endif

        </div>

    @endif

</x-app-layout>