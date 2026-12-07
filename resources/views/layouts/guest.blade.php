<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>AlergTO | Acesso ao sistema</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen bg-white
             font-sans text-heading antialiased">

    <main class="grid min-h-screen lg:grid-cols-2">

        {{-- Apresentação institucional --}}

        <section class="relative hidden overflow-hidden
                        bg-gradient-to-br from-primary-800
                        to-primary-600 p-12 text-white
                        lg:flex lg:flex-col
                        lg:justify-between xl:p-16">

            {{-- Identidade visual --}}

            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12 items-center
                            justify-center rounded-xl
                            bg-white/15">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="M12 8v6M9 11h6"/>

                    </svg>

                </div>

                <div>

                    <div class="text-3xl font-bold">

                        AlergTO

                    </div>

                    <p class="text-xs text-blue-100">

                        Sistema de Registro de Alergias

                    </p>

                </div>

            </div>


            {{-- Conteúdo institucional --}}

            <div class="relative z-10 max-w-lg">

                <h1 class="text-4xl font-bold
                           leading-tight tracking-tight
                           text-white xl:text-5xl">

                    Informação que protege vidas.

                </h1>

                <p class="mt-6 text-base leading-relaxed
                          text-blue-100">

                    Consulta e registro de históricos de
                    alergias para apoiar a segurança
                    assistencial nas unidades de saúde.

                </p>

                <div class="mt-10 space-y-5">

                    @foreach ([
                        'Histórico de alergias centralizado',
                        'Apoio à tomada de decisão clínica',
                        'Acesso restrito a usuários autorizados',
                    ] as $feature)

                        <div class="flex items-center gap-3">

                            <div class="flex h-8 w-8
                                        shrink-0 items-center
                                        justify-center
                                        rounded-full bg-white/15">

                                <x-icon
                                    name="check"
                                    class="h-5 w-5"
                                />

                            </div>

                            <span class="text-sm">

                                {{ $feature }}

                            </span>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- Rodapé institucional --}}

            <div class="text-xs text-blue-100">

                AlergTO • Segurança assistencial

            </div>


            {{-- Elementos decorativos --}}

            <div class="pointer-events-none absolute
                        -bottom-40 -left-40 h-96 w-96
                        rounded-full bg-white/5">
            </div>

            <div class="pointer-events-none absolute
                        -right-32 -top-32 h-96 w-96
                        rounded-full bg-white/5">
            </div>

        </section>


        {{-- Área de autenticação --}}

        <section class="flex min-h-screen items-center
                        justify-center px-6 py-12
                        sm:px-12">

            <div class="w-full max-w-md">

                {{-- Logo para dispositivos móveis --}}

                <div class="mb-10 lg:hidden">

                    <x-application-logo />

                </div>

                {{ $slot }}

            </div>

        </section>

    </main>

</body>

</html>