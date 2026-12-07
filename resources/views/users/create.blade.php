<x-app-layout>

    {{-- Cabeçalho --}}

    <x-page-header
        title="Novo usuário"
        description="Cadastre um usuário e configure suas permissões de acesso."
    >

        <x-slot name="actions">

            <a
                href="{{ route('users.index') }}"
                class="btn-secondary"
            >

                <x-icon name="arrow-left" />

                Voltar

            </a>

        </x-slot>

    </x-page-header>


    <form
        method="POST"
        action="{{ route('users.store') }}"
        class="space-y-6"
    >

        @csrf


        {{-- Informações do usuário --}}

        <div class="app-card overflow-hidden">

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

                            Informações do usuário

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Dados de identificação e
                            vinculação profissional.

                        </p>

                    </div>

                </div>

            </div>


            <div class="card-body space-y-6">

                @include('users.partials.form')


                {{-- Orientação sobre os perfis --}}

                <div class="rounded-lg border
                            border-blue-200 bg-blue-50 p-4">

                    <div class="flex items-start gap-3">

                        <x-icon
                            name="info"
                            class="mt-0.5 shrink-0 text-blue-600"
                        />

                        <div class="space-y-2 text-sm text-blue-800">

                            <h3 class="font-semibold">

                                Perfis de acesso

                            </h3>

                            <p>

                                <strong>Administrador:</strong>
                                acesso às funcionalidades
                                assistenciais e administrativas
                                do sistema.

                            </p>

                            <p>

                                <strong>Profissional de saúde:</strong>
                                acesso ao gerenciamento de pacientes,
                                alergias e substâncias.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Credenciais de acesso --}}

        <div class="app-card overflow-hidden">

            <div class="card-header">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11
                                shrink-0 items-center
                                justify-center rounded-lg
                                bg-primary-50 text-primary">

                        <x-icon name="lock" />

                    </div>

                    <div>

                        <h2 class="font-semibold text-heading">

                            Credenciais de acesso

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Defina a senha inicial do usuário.

                        </p>

                    </div>

                </div>

            </div>


            <div class="card-body space-y-6">

                @include('users.partials.password-fields')


                {{-- Situação inicial --}}

                <div class="rounded-lg border
                            border-blue-200 bg-blue-50 p-4">

                    <div class="flex items-start gap-3">

                        <x-icon
                            name="info"
                            class="mt-0.5 shrink-0 text-blue-600"
                        />

                        <div>

                            <h3 class="text-sm font-semibold
                                       text-blue-800">

                                Situação inicial do usuário

                            </h3>

                            <div class="mt-2">

                                <x-user-status :active="true" />

                            </div>

                            <p class="mt-2 text-sm
                                      leading-relaxed text-blue-700">

                                O usuário será cadastrado como ativo
                                e poderá acessar o sistema com
                                as credenciais definidas.

                                O cadastro será registrado
                                na auditoria.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Ações --}}

        <div class="flex flex-col-reverse gap-3
                    sm:flex-row sm:justify-end">

            <a
                href="{{ route('users.index') }}"
                class="btn-secondary justify-center"
            >

                Cancelar

            </a>

            <x-primary-button
                type="submit"
                class="justify-center"
            >

                <x-icon name="check" />

                Cadastrar usuário

            </x-primary-button>

        </div>

    </form>

</x-app-layout>