
<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Privacidade | AlergTO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon"
          type="image/svg+xml"
          href="{{ asset('favicon.svg') }}">

</head>

<body class="flex min-h-screen flex-col
             bg-slate-50 font-sans text-slate-700">

    {{-- Cabeçalho institucional --}}

    <header class="relative overflow-hidden
                   bg-gradient-to-br from-primary-800
                   to-primary-600 text-white">

        {{-- Elementos decorativos --}}

        <div class="pointer-events-none absolute inset-0
                    overflow-hidden"
             aria-hidden="true">

            <div class="absolute -right-32 -top-32
                        h-96 w-96 rounded-full
                        border border-white/10">
            </div>

            <div class="absolute -right-20 -top-20
                        h-72 w-72 rounded-full
                        border border-white/10">
            </div>

            <svg class="absolute bottom-10 right-16
                        h-20 w-20 text-white opacity-10"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 22s8-4 8-11V5
                         l-8-3-8 3v6
                         c0 7 8 11 8 11z"/>

                <path d="M9 12l2 2 4-4"/>

            </svg>

        </div>

        <div class="relative z-10 mx-auto
                    max-w-5xl px-6 py-8 sm:px-10">

            {{-- Identidade visual --}}

            <div class="flex flex-wrap items-center
                        justify-between gap-5">

                <a href="{{ route('login') }}"
                class="inline-flex origin-left scale-125">

                    <x-application-logo variant="light" />

                </a>

                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2
                          rounded-lg border border-white/20
                          bg-white/10 px-4 py-2.5
                          text-sm font-medium text-white
                          transition-colors hover:bg-white/20">

                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M19 12H5M12 19l-7-7 7-7"/>

                    </svg>

                    Voltar ao sistema

                </a>

            </div>

            {{-- Título da página --}}

            <div class="pb-6 pt-12">

                <h1 class="text-3xl font-bold
                        tracking-tight sm:text-4xl !text-white">

                    Privacidade e proteção de dados

                </h1>

                <p class="mt-4 max-w-2xl text-sm
                          leading-relaxed text-blue-100
                          sm:text-base">

                    Compromisso com a segurança e a
                    responsabilidade no tratamento das
                    informações de saúde.

                </p>

            </div>

        </div>

    </header>


    {{-- Conteúdo principal --}}

    <main class="mx-auto w-full max-w-5xl
                 flex-1 px-6 py-10 sm:px-10">

        <div class="space-y-5">


            {{-- 1. Finalidade do sistema --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-blue-50
                                text-blue-600">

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

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-slate-900">

                            1. Finalidade do sistema

                        </h2>

                        <p class="text-sm leading-relaxed">

                            O AlergTO é um projeto destinado ao
                            registro e à consulta de informações
                            relacionadas ao histórico de alergias
                            e reações adversas, visando apoiar
                            a segurança do paciente.

                        </p>

                    </div>

                </div>

            </section>


            {{-- 2. Ambiente demonstrativo --}}

            <section class="rounded-xl border
                            border-amber-200 bg-amber-50
                            p-6">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-amber-100
                                text-amber-700">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <circle cx="12" cy="12" r="10"/>

                            <path d="M12 11v5M12 8h.01"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-amber-900">

                            2. Ambiente demonstrativo

                        </h2>

                        <p class="text-sm leading-relaxed
                                  text-amber-900">

                            Esta versão possui finalidade acadêmica
                            e demonstrativa.

                            <strong>
                                Não devem ser cadastrados dados
                                pessoais ou informações clínicas
                                de pacientes reais.
                            </strong>

                        </p>

                    </div>

                </div>

            </section>


            {{-- 3. Controle de acesso --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-blue-50
                                text-blue-600">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <rect x="3" y="11"
                                  width="18" height="11"
                                  rx="2"/>

                            <path d="M7 11V7a5 5
                                     0 0 1 10 0v4"/>

                            <path d="M12 15v3"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-slate-900">

                            3. Controle de acesso

                        </h2>

                        <p class="text-sm leading-relaxed">

                            O acesso às funcionalidades do sistema
                            é restrito a usuários autenticados,
                            conforme as permissões atribuídas
                            ao seu perfil.

                        </p>

                    </div>

                </div>

            </section>


            {{-- 4. Segurança e rastreabilidade --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-blue-50
                                text-blue-600">

                        <svg class="h-6 w-6"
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

                    </div>

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-slate-900">

                            4. Segurança e rastreabilidade

                        </h2>

                        <p class="text-sm leading-relaxed">

                            O sistema utiliza mecanismos de
                            autenticação, controle de acesso,
                            validação de informações e registro
                            de operações para auxiliar na proteção
                            e rastreabilidade dos dados.

                        </p>

                    </div>

                </div>

            </section>


            {{-- 5. Responsabilidade de utilização --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-blue-50
                                text-blue-600">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <circle cx="12" cy="7" r="4"/>

                            <path d="M4 21v-2a8 8
                                     0 0 1 16 0v2"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-slate-900">

                            5. Responsabilidade de utilização

                        </h2>

                        <p class="text-sm leading-relaxed">

                            Os usuários devem preservar a
                            confidencialidade de suas credenciais,
                            utilizar o sistema de maneira
                            responsável e encerrar a sessão
                            após a utilização.

                        </p>

                    </div>

                </div>

            </section>


            {{-- 6. Proteção de dados pessoais --}}

            <section class="rounded-xl border
                            border-slate-200 bg-white
                            p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-xl bg-blue-50
                                text-blue-600">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M14 2H6a2 2
                                     0 0 0-2 2v16
                                     a2 2 0 0 0 2 2h12
                                     a2 2 0 0 0 2-2V8z"/>

                            <path d="M14 2v6h6"/>

                            <path d="M8 13h8M8 17h8"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="mb-2 text-base
                                   font-semibold text-slate-900">

                            6. Proteção de dados pessoais

                        </h2>

                        <p class="text-sm leading-relaxed">

                            O desenvolvimento do AlergTO considera
                            princípios de privacidade e segurança
                            previstos na Lei Geral de Proteção de
                            Dados Pessoais (Lei nº 13.709/2018).

                            A utilização em ambientes assistenciais
                            reais depende de avaliação técnica,
                            jurídica e institucional específica.

                        </p>

                    </div>

                </div>

            </section>

        </div>

    </main>


    {{-- Rodapé institucional --}}

    <footer class="border-t border-slate-200
                   bg-white px-6 py-5">

        <div class="mx-auto max-w-5xl
                    space-y-1 sm:px-4">

            <p class="text-xs font-medium text-slate-600">

                AlergTO - Tecnologia a favor da segurança assistencial.

            </p>

            <p class="text-xs text-muted">

                © 2026 AlergTO. Todos os direitos reservados.

            </p>

        </div>

    </footer>

</body>

</html>
