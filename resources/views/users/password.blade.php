<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Redefinir senha"
        description="Gerencie as credenciais de acesso do usuário."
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

                    <div class="flex h-14 w-14 shrink-0
                                items-center justify-center
                                rounded-full bg-blue-100
                                text-lg font-semibold text-blue-700">

                        {{ mb_strtoupper($initials) }}

                    </div>

                    <div>

                        <h2 class="text-lg font-semibold text-heading">

                            {{ $user->name }}

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            {{ $user->email }}

                        </p>

                        <p class="mt-1 text-sm text-muted">

                            {{ $user->healthUnit?->name
                                ?? 'Unidade não vinculada' }}

                        </p>

                        <div class="mt-3 flex flex-wrap
                                    items-center gap-2">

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


        {{-- Formulário de redefinição --}}

        <form
            method="POST"
            action="{{ route('users.password.update', $user) }}"
            autocomplete="off"
        >

            @csrf

            @method('PATCH')


            <div class="app-card overflow-hidden">


                {{-- Cabeçalho do formulário --}}

                <div class="card-header">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0
                                    items-center justify-center
                                    rounded-lg bg-primary-50
                                    text-primary">

                            <x-icon name="lock" />

                        </div>

                        <div>

                            <h2 class="font-semibold text-heading">

                                Nova senha de acesso

                            </h2>

                            <p class="mt-1 text-sm text-muted">

                                Defina uma nova senha segura
                                para o usuário.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Campos da senha --}}

                <div class="card-body space-y-6">

                    @include('users.partials.password-fields')


                    {{-- Aviso de segurança --}}

                    <div class="rounded-lg border
                                border-amber-200
                                bg-amber-50 p-4">

                        <div class="flex items-start gap-3">

                            <x-icon
                                name="alert"
                                class="mt-0.5 shrink-0
                                       text-amber-600"
                            />

                            <div class="text-sm text-amber-800">

                                <h3 class="font-semibold">

                                    Atenção

                                </h3>

                                <p class="mt-2 leading-relaxed">

                                    As sessões existentes serão
                                    revogadas. O usuário deverá
                                    realizar um novo login
                                    utilizando a nova senha.

                                </p>

                                @if ($user->id === auth()->id())

                                    <p class="mt-3 font-medium">

                                        Você está redefinindo sua
                                        própria senha. Sua sessão
                                        também será encerrada.

                                    </p>

                                @endif

                                @unless ($user->is_active)

                                    <p class="mt-3">

                                        Este usuário está inativo.
                                        A redefinição da senha não
                                        restabelecerá seu acesso
                                        ao sistema.

                                    </p>

                                @endunless

                            </div>

                        </div>

                    </div>


                    {{-- Orientação sobre auditoria --}}

                    <div class="rounded-lg border
                                border-blue-200
                                bg-blue-50 p-4">

                        <div class="flex items-start gap-3">

                            <x-icon
                                name="info"
                                class="mt-0.5 shrink-0
                                       text-blue-600"
                            />

                            <div class="text-sm text-blue-800">

                                <h3 class="font-semibold">

                                    Segurança e rastreabilidade

                                </h3>

                                <p class="mt-2 leading-relaxed">

                                    A operação será registrada na
                                    auditoria do sistema, sem
                                    armazenar a senha anterior
                                    ou a nova senha no histórico.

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

                        <x-icon name="lock" />

                        Redefinir senha

                    </x-primary-button>

                </div>

            </div>

        </form>

    </div>

</x-app-layout>