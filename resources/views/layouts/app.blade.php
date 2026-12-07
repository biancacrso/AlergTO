<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>AlergTO | Sistema de Registro de Alergias</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

</head>

<body class="min-h-screen bg-surface
             font-sans text-heading antialiased">

    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="min-h-screen"
    >

        {{-- Fundo escurecido em dispositivos móveis --}}

        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40
                   bg-slate-900/50 lg:hidden"
            aria-hidden="true"
        ></div>


        {{-- Menu lateral --}}

        @include('layouts.navigation')


        {{-- Área principal --}}

        <div class="flex min-h-screen flex-col lg:pl-72">

            {{-- Cabeçalho --}}

            @include('layouts.header')


            {{-- Conteúdo das páginas --}}

            <main class="flex-1">

                <div class="page-container">

                    {{-- Compatibilidade com o Breeze --}}

                    @isset($header)

                        <div class="mb-6">

                            {{ $header }}

                        </div>

                    @endisset


                    {{-- Mensagens de retorno --}}

                    @if (
                        session('success')
                        || session('error')
                        || session('warning')
                    )

                        <div class="mb-6">

                            <x-flash-message />

                        </div>

                    @endif


                    {{-- Conteúdo dinâmico --}}

                    {{ $slot }}

                </div>

            </main>


            {{-- Rodapé --}}

            <footer class="border-t border-border bg-white px-6 py-4">

                <div class="flex flex-col gap-3 sm:flex-row
                            sm:items-center sm:justify-between">

                    <div class="space-y-1">

                        <p class="text-xs font-medium text-slate-600">
                            AlergTO - Tecnologia a favor da segurança assistencial.
                        </p>

                        <p class="text-xs text-muted">
                            © 2026 AlergTO. Todos os direitos reservados.
                        </p>

                    </div>

                    <a href="{{ route('privacy') }}"
                    class="inline-flex items-center gap-2
                            text-xs font-medium text-blue-600
                            transition-colors hover:text-blue-800
                            hover:underline">

                        <svg class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">

                            <path d="M12 22s8-4 8-11V5
                                    l-8-3-8 3v6
                                    c0 7 8 11 8 11z"/>

                            <path d="M9 12l2 2 4-4"/>

                        </svg>

                        Privacidade e proteção de dados

                    </a>

                </div>

            </footer>

        </div>

    </div>

</body>

</html>