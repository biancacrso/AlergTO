<x-app-layout>


    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Nova substância"
        description="Cadastre uma substância no catálogo do AlergTO."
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


    {{-- Formulário de cadastro --}}

    <form
        method="POST"
        action="{{ route('substances.store') }}"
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

                        <x-icon name="plus" />

                    </div>

                    <div>

                        <h2 class="font-semibold text-heading">

                            Informações da substância

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Preencha os dados para inclusão
                            no catálogo.

                        </p>

                    </div>

                </div>

            </div>


            {{-- Campos do formulário --}}

            <div class="card-body space-y-6">

                @include('substances.partials.form')


                {{-- Orientações de cadastro --}}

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

                                Padronização do catálogo

                            </h3>

                            <p class="mt-2 text-sm
                                      leading-relaxed
                                      text-blue-700">

                                Verifique se a substância já
                                está cadastrada antes de
                                realizar uma nova inclusão.

                                Após o cadastro, ela estará
                                disponível para vinculação
                                aos registros de alergias.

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

                    Cadastrar substância

                </x-primary-button>

            </div>

        </div>

    </form>

</x-app-layout>