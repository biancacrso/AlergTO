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

            <footer class="border-t border-border
                           bg-white px-6 py-4">

                <div class="flex flex-col gap-2
                            text-xs text-muted
                            sm:flex-row
                            sm:items-center
                            sm:justify-between">

                    <p>

                        AlergTO — Sistema de Registro
                        de Alergias

                    </p>

                    <p>

                        Ambiente de desenvolvimento
                        • MVP

                    </p>

                </div>

            </footer>

        </div>

    </div>

</body>

</html>