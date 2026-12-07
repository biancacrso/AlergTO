<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Editar paciente"
        description="Atualize os dados de identificação do paciente."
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


    {{-- Formulário de edição --}}

    <form
        method="POST"
        action="{{ route('patients.update', $patient) }}"
    >

        @csrf

        @method('PUT')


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

                            Atualização das informações
                            cadastrais do paciente.

                        </p>

                    </div>

                </div>

            </div>


            {{-- Campos do formulário --}}

            <div class="card-body space-y-6">

                @include('patients.partials.form')


                {{-- Orientação sobre as alterações --}}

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

                                Registro de alterações

                            </h3>

                            <p class="mt-2 text-sm
                                      leading-relaxed
                                      text-blue-700">

                                As alterações cadastrais
                                serão registradas na
                                auditoria do sistema.

                                O histórico de alergias
                                não será modificado.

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

                    Salvar alterações

                </x-primary-button>

            </div>

        </div>

    </form>

</x-app-layout>