<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Novo paciente"
        description="Preencha os dados de identificação do paciente."
    >

        <x-slot name="actions">

            <a
                href="{{ route('patients.index') }}"
                class="btn-secondary"
            >

                <x-icon name="arrow-left" />

                Voltar

            </a>

        </x-slot>

    </x-page-header>


    {{-- Formulário de cadastro --}}

    <form
        method="POST"
        action="{{ route('patients.store') }}"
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

                        <x-icon name="users" />

                    </div>

                    <div>

                        <h2 class="font-semibold text-heading">

                            Dados de identificação

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Informações básicas para
                            identificação do paciente.

                        </p>

                    </div>

                </div>

            </div>


            {{-- Campos do formulário --}}

            <div class="card-body space-y-6">

                @include('patients.partials.form')


                {{-- Situação inicial do histórico --}}

                <div class="rounded-lg border
                            border-border bg-slate-50 p-4">

                    <div class="flex items-start gap-3">

                        <x-icon
                            name="clipboard"
                            class="mt-1 text-slate-500"
                        />

                        <div>

                            <h3 class="text-sm font-semibold
                                       text-heading">

                                Histórico de alergias

                            </h3>

                            <p class="mt-2 text-sm
                                      leading-relaxed
                                      text-muted">

                                Após o cadastro, será possível
                                registrar alergias ou informar
                                o resultado da investigação.

                            </p>

                            <div class="mt-3">

                                <x-allergy-status
                                    status="not_investigated"
                                />

                            </div>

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
                    href="{{ route('patients.index') }}"
                    class="btn-secondary justify-center"
                >

                    Cancelar

                </a>

                <x-primary-button
                    type="submit"
                    class="justify-center"
                >

                    <x-icon name="check" />

                    Cadastrar paciente

                </x-primary-button>

            </div>

        </div>

    </form>

</x-app-layout>