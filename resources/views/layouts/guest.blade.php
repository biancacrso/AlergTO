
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

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

</head>

<body class="min-h-screen bg-white font-sans
             text-heading antialiased">

    <main class="grid min-h-screen lg:grid-cols-2">

        {{-- Painel institucional --}}

        <section class="relative hidden overflow-hidden
                        bg-gradient-to-br from-primary-800
                        to-primary-600 p-12 text-white
                        lg:flex lg:flex-col lg:justify-center
                        xl:p-16">

            {{-- Elementos decorativos de fundo --}}

            <div class="pointer-events-none absolute inset-0"
                 aria-hidden="true">

                {{-- Molduras circulares superiores --}}

                <div class="absolute -right-32 -top-32
                            h-96 w-96 rounded-full
                            border border-white/10">
                </div>

                <div class="absolute -right-20 -top-20
                            h-72 w-72 rounded-full
                            border border-white/10">
                </div>

                {{-- Molduras circulares inferiores --}}

                <div class="absolute -bottom-40 -left-40
                            h-96 w-96 rounded-full
                            border border-white/10">
                </div>

                <div class="absolute -bottom-28 -left-28
                            h-72 w-72 rounded-full
                            border border-white/10">
                </div>

                {{-- Cruz médica superior --}}

                <svg class="absolute right-16 top-24
                            h-20 w-20 text-white opacity-10"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round">

                    <path d="M12 4v16M4 12h16"/>

                </svg>

                {{-- Cruz médica inferior --}}

                <svg class="absolute bottom-40 left-16
                            h-12 w-12 text-white opacity-10"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round">

                    <path d="M12 4v16M4 12h16"/>

                </svg>

                {{-- Linha de sinais vitais --}}

                <svg class="absolute bottom-12 -left-10
                            w-96 text-white opacity-10"
                     viewBox="0 0 320 100"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M0 50 H65 L80 30 L95 75
                             L115 10 L135 50 H320"/>

                </svg>

                {{-- Estetoscópio --}}

                <svg class="absolute bottom-16 right-12
                            h-36 w-36 text-white opacity-10"
                     viewBox="0 0 64 64"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 5H6v17
                             C6 43 40 43 40 22V5h-6"/>

                    <path d="M23 38v9
                             C23 65 55 65 55 43"/>

                    <circle cx="55" cy="36" r="7"/>

                    <path d="M12 2v6M34 2v6"/>

                </svg>

                {{-- Prancheta clínica --}}

                <svg class="absolute right-8 top-1/3
                            h-28 w-28 rotate-12
                            text-white opacity-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="5" y="4"
                          width="14" height="18" rx="2"/>

                    <rect x="9" y="2"
                          width="6" height="4" rx="1"/>

                    <path d="M9 12h6M12 9v6M9 18h6"/>

                </svg>

            </div>

            {{-- Conteúdo institucional --}}

            <div class="relative z-10 mx-auto
                        w-full max-w-lg">

                {{-- Nova identidade visual --}}

                <div class="mb-10 flex items-center gap-4">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-20 w-20 shrink-0"
                         viewBox="0 0 64 64"
                         fill="none"
                         aria-hidden="true">

                        {{-- Coração --}}

                        <path
                            d="M33 53 C24 47 5 34 5 19
                               C5 5 22 1 32 14
                               C43 1 59 6 59 20
                               C59 23 58 26 57 28"
                            stroke="#A5F3FC"
                            stroke-width="8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        {{-- Cruz médica --}}

                        <path
                            d="M45 27 H53 V36 H62 V44
                               H53 V53 H45 V44 H36
                               V36 H45 Z"
                            fill="#FFFFFF"
                        />

                    </svg>

                    <div class="text-5xl font-bold
                                tracking-tight text-white
                                xl:text-6xl">

                        Alerg<span class="text-cyan-200">TO</span>

                    </div>

                </div>

                {{-- Descrição institucional --}}

                <h1 class="text-xl font-medium
                           leading-relaxed text-white
                           xl:text-2xl">

                    Consulta e registro de alergias para uma
                    assistência mais segura nas unidades
                    de saúde do Tocantins.

                </h1>

                {{-- Características do sistema --}}

                <div class="mt-10 space-y-5">

                    {{-- Informação que protege vidas --}}

                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0
                                    items-center justify-center
                                    rounded-xl bg-white/10
                                    text-cyan-200">

                            <svg class="h-6 w-6"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="M20.8 4.6a5.5 5.5
                                         0 0 0-7.8 0L12 5.7
                                         l-1.1-1.1a5.5 5.5
                                         0 0 0-7.8 7.8
                                         L12 21l8.8-8.6
                                         a5.5 5.5 0 0 0 0-7.8z"/>

                                <path d="M3 12h5l2-4
                                         3 8 2-4h6"/>

                            </svg>

                        </div>

                        <span class="text-sm font-medium
                                     text-blue-50 xl:text-base">

                            Informação que protege vidas

                        </span>

                    </div>

                    {{-- Apoio à decisão clínica --}}

                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0
                                    items-center justify-center
                                    rounded-xl bg-white/10
                                    text-cyan-200">

                            <svg class="h-6 w-6"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <rect x="5" y="4"
                                      width="14" height="18"
                                      rx="2"/>

                                <rect x="9" y="2"
                                      width="6" height="4"
                                      rx="1"/>

                                <path d="M9 13l2 2 4-4"/>

                                <path d="M9 18h6"/>

                            </svg>

                        </div>

                        <span class="text-sm font-medium
                                     text-blue-50 xl:text-base">

                            Apoio à tomada de decisão clínica

                        </span>

                    </div>

                    {{-- Acesso restrito --}}

                    <div class="flex items-center gap-4">

                        <div class="flex h-11 w-11 shrink-0
                                    items-center justify-center
                                    rounded-xl bg-white/10
                                    text-cyan-200">

                            <svg class="h-6 w-6"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="M12 22s8-4 8-11
                                         V5l-8-3-8 3v6
                                         c0 7 8 11 8 11z"/>

                                <path d="M9 12l2 2 4-4"/>

                            </svg>

                        </div>

                        <span class="text-sm font-medium
                                     text-blue-50 xl:text-base">

                            Acesso restrito a profissionais de saúde

                        </span>

                    </div>

                </div>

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
