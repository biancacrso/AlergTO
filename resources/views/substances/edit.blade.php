<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Editar substância"
        description="Atualize as informações da substância cadastrada."
    >

        <x-slot name="actions">

            <a
                href="{{ route('substances.index') }}"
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
        action="{{ route('substances.update', $substance) }}"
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

                        <x-icon name="edit" />

                    </div>

                    <div>

                        <h2 class="font-semibold text-heading">

                            Informações da substância

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Atualização do registro existente.

                        </p>

                    </div>

                </div>

            </div>


            {{-- Campos do formulário --}}

            <div class="card-body space-y-6">

                @include('substances.partials.form')


                {{-- Orientações sobre a edição --}}

                <div class="rounded-lg border
                            border-blue-200 bg-blue-50 p-4">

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

                                As alterações realizadas serão
                                registradas na auditoria do sistema.

                                Os vínculos existentes com
                                registros de alergias serão
                                preservados.

                            </p>

                            <p class="mt-2 text-sm
                                      leading-relaxed
                                      text-blue-700">

                                Utilize a edição somente para
                                corrigir ou complementar as
                                informações desta substância.

                            </p>

                            <p class="mt-3 text-sm text-blue-800">

                                <strong>
                                    Responsável pela atualização:
                                </strong>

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
                    href="{{ route('substances.index') }}"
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