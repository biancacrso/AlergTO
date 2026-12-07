
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Privacidade | AlergTO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-700">

    <main class="mx-auto max-w-3xl px-6 py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">
                Alerg<span class="text-blue-600">TO</span>
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Sistema de Registro de Alergias
            </p>
        </div>

        <div class="rounded-xl border border-slate-200
                    bg-white p-6 shadow-sm sm:p-8">

            <h2 class="mb-6 text-2xl font-semibold text-slate-900">
                Privacidade e proteção de dados
            </h2>

            <div class="space-y-6 text-sm leading-relaxed">

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        1. Finalidade do sistema
                    </h3>

                    <p>
                        O AlergTO é um projeto destinado ao registro
                        e à consulta de informações relacionadas ao
                        histórico de alergias e reações adversas,
                        visando apoiar a segurança do paciente.
                    </p>
                </section>

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        2. Ambiente demonstrativo
                    </h3>

                    <p>
                        Esta versão possui finalidade acadêmica e
                        demonstrativa. Não devem ser cadastrados
                        dados pessoais ou informações clínicas de
                        pacientes reais.
                    </p>
                </section>

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        3. Controle de acesso
                    </h3>

                    <p>
                        O acesso às funcionalidades do sistema é
                        restrito a usuários autenticados, conforme
                        as permissões atribuídas ao seu perfil.
                    </p>
                </section>

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        4. Segurança e rastreabilidade
                    </h3>

                    <p>
                        O sistema utiliza mecanismos de autenticação,
                        controle de acesso, validação de informações
                        e registro de operações para auxiliar na
                        proteção e rastreabilidade dos dados.
                    </p>
                </section>

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        5. Responsabilidade de utilização
                    </h3>

                    <p>
                        Os usuários devem preservar a
                        confidencialidade de suas credenciais,
                        utilizar o sistema de maneira responsável
                        e encerrar a sessão após a utilização.
                    </p>
                </section>

                <section>
                    <h3 class="mb-2 font-semibold text-slate-900">
                        6. Proteção de dados pessoais
                    </h3>

                    <p>
                        O desenvolvimento do AlergTO considera
                        princípios de privacidade e segurança
                        previstos na Lei Geral de Proteção de Dados
                        Pessoais (Lei nº 13.709/2018).
                        A utilização em ambientes assistenciais reais
                        depende de avaliação técnica, jurídica e
                        institucional específica.
                    </p>
                </section>

            </div>

            <div class="mt-8 border-t border-slate-200 pt-6">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center rounded-lg
                          bg-blue-600 px-4 py-2 text-sm
                          font-medium text-white hover:bg-blue-700">
                    Voltar ao sistema
                </a>
            </div>

        </div>

        <footer class="mt-6 text-center text-xs text-slate-500">
            AlergTO — Ambiente demonstrativo
        </footer>

    </main>

</body>
</html>