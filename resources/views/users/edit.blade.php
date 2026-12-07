<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Editar usuário"
        description="Atualize os dados e as permissões de acesso do usuário."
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


    <div class="space-y-6">


        {{-- Identificação do usuário --}}

        <div class="app-card">

            <div class="card-body">

                @php

                    $initials = collect(
                        preg_split('/\s+/', trim($user->name))
                    )
                        ->filter()
                        ->take(2)
                        ->map(fn ($word) => mb_substr($word, 0, 1))
                        ->implode('');

                @endphp

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14
                                shrink-0 items-center
                                justify-center rounded-full
                                bg-blue-100 text-lg
                                font-semibold text-blue-700">

                        {{ mb_strtoupper($initials) }}

                    </div>

                    <div>

                        <h2 class="text-lg font-semibold text-heading">

                            {{ $user->name }}

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            {{ $user->email }}

                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">

                            <x-user-role :role="$user->role" />

                            <x-user-status :active="$user->is_active" />

                            @if ($user->id === auth()->id())

                                <span class="text-xs font-medium
                                             text-blue-600">

                                    Seu usuário

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Formulário de edição --}}

        <form
            method="POST"
            action="{{ route('users.update', $user) }}"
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

                                Informações do usuário

                            </h2>

                            <p class="mt-1 text-sm text-muted">

                                Atualização dos dados de identificação
                                e vinculação profissional.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Campos do formulário --}}

                <div class="card-body space-y-6">

                    @include('users.partials.form')


                    {{-- Aviso de segurança --}}

                    @if ($user->id === auth()->id())

                        <div class="rounded-lg border
                                    border-amber-200
                                    bg-amber-50 p-4">

                            <div class="flex items-start gap-3">

                                <x-icon
                                    name="lock"
                                    class="mt-0.5 shrink-0
                                           text-amber-600"
                                />

                                <div class="text-sm text-amber-800">

                                    <h3 class="font-semibold">

                                        Proteção da conta administrativa

                                    </h3>

                                    <p class="mt-2">

                                        Você está editando sua própria
                                        conta. Não é permitido remover
                                        seus privilégios administrativos.

                                    </p>

                                </div>

                            </div>

                        </div>

                    @endif


                    {{-- Orientações sobre auditoria --}}

                    <div class="rounded-lg border
                                border-blue-200 bg-blue-50 p-4">

                        <div class="flex items-start gap-3">

                            <x-icon
                                name="info"
                                class="mt-0.5 shrink-0
                                       text-blue-600"
                            />

                            <div class="text-sm text-blue-800">

                                <h3 class="font-semibold">

                                    Registro de alterações

                                </h3>

                                <p class="mt-2 leading-relaxed">

                                    As alterações realizadas serão
                                    registradas na auditoria do sistema.

                                    A senha e a situação atual do usuário
                                    serão preservadas.

                                </p>

                                <p class="mt-3">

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
                            border-t border-border px-6 py-4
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

                        Salvar alterações

                    </x-primary-button>

                </div>

            </div>

        </form>

    </div>

</x-app-layout>