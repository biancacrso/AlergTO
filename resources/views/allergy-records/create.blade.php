<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Registrar alergia"
        description="Adicione um registro ao histórico clínico do paciente."
    >

        <x-slot name="actions">

            <a
                href="{{ route('patients.show', $patient) }}"
                class="btn-secondary"
            >

                <x-icon name="arrow-left" />

                Voltar

            </a>

        </x-slot>

    </x-page-header>


    <div class="space-y-6">


        {{-- Identificação do paciente --}}

        <div class="app-card">

            <div class="card-body">

                <div class="flex items-center gap-4">

                    <div class="flex h-12 w-12
                                shrink-0 items-center
                                justify-center rounded-full
                                bg-primary-50 text-primary">

                        <x-icon
                            name="users"
                            class="h-6 w-6"
                        />

                    </div>

                    <div>

                        <h2 class="text-base font-semibold
                                   text-heading">

                            {{ $patient->name }}

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            CNS: {{ $patient->cns }}

                        </p>

                        <p class="mt-1 text-xs text-muted">

                            Data de nascimento:

                            {{ $patient->birth_date
                                ?->format('d/m/Y') }}

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- Formulário de cadastro --}}

        <form
            method="POST"
            action="{{ route(
                'patients.allergy-records.store',
                $patient
            ) }}"
        >

            @csrf


            <div class="app-card overflow-hidden">

                {{-- Cabeçalho do formulário --}}

                <div class="card-header">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11
                                    shrink-0 items-center
                                    justify-center rounded-lg
                                    bg-primary-50 text-primary">

                            <x-icon name="clipboard" />

                        </div>

                        <div>

                            <h2 class="font-semibold text-heading">

                                Informações clínicas

                            </h2>

                            <p class="mt-1 text-sm text-muted">

                                Preencha os dados relacionados
                                à reação apresentada.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Campos do formulário --}}

                <div class="card-body space-y-6">

                    @include('allergy-records.partials.form')


                    {{-- Informações de rastreabilidade --}}

                    <div class="rounded-lg border
                                border-blue-200
                                bg-blue-50 p-4">

                        <div class="flex items-start gap-3">

                            <x-icon
                                name="info"
                                class="mt-0.5 shrink-0
                                       text-blue-600"
                            />

                            <div>

                                <h3 class="text-sm font-semibold
                                           text-blue-800">

                                    Identificação do registro

                                </h3>

                                <p class="mt-2 text-sm
                                          leading-relaxed
                                          text-blue-700">

                                    O profissional responsável,
                                    a data e a hora do registro
                                    serão identificados
                                    automaticamente pelo sistema.

                                </p>

                                <p class="mt-3 text-sm
                                          text-blue-800">

                                    <strong>Responsável:</strong>

                                    {{ auth()->user()->name }}

                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Ações do formulário --}}

                <div class="flex flex-col-reverse gap-3
                            border-t border-border
                            px-6 py-4 sm:flex-row
                            sm:justify-end">

                    <a
                        href="{{ route('patients.show', $patient) }}"
                        class="btn-secondary justify-center"
                    >

                        Cancelar

                    </a>

                    <x-primary-button
                        type="submit"
                        class="justify-center"
                    >

                        <x-icon name="check" />

                        Registrar alergia

                    </x-primary-button>

                </div>

            </div>

        </form>

    </div>

</x-app-layout>