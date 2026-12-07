<x-guest-layout>

    {{-- Cabeçalho --}}

    <div class="mb-8">

        <h2 class="text-3xl font-bold
                   tracking-tight text-heading">

            Acesse sua conta

        </h2>

        <p class="mt-2 text-sm text-muted">

            Informe suas credenciais para continuar.

        </p>

    </div>


    {{-- Mensagens de retorno --}}

    <div class="mb-4">

        <x-flash-message />

        <x-auth-session-status
            class="mb-4"
            :status="session('status')"
        />

    </div>


    {{-- Formulário de autenticação --}}

    <form method="POST"
          action="{{ route('login') }}"
          class="space-y-5">

        @csrf


        {{-- E-mail --}}

        <div>

            <x-input-label
                for="email"
                value="E-mail"
                :required="true"
            />

            <x-text-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="usuario@exemplo.com"
                autocomplete="username"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('email')"
            />

        </div>


        {{-- Senha --}}

        <div x-data="{ showPassword: false }">

            <x-input-label
                for="password"
                value="Senha"
                :required="true"
            />

            <div class="relative">

                <x-text-input
                    id="password"
                    type="password"
                    x-bind:type="showPassword
                        ? 'text'
                        : 'password'"
                    name="password"
                    placeholder="Informe sua senha"
                    autocomplete="current-password"
                    class="pr-12"
                    required
                />

                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword
                        ? 'Ocultar senha'
                        : 'Mostrar senha'"
                    :aria-pressed="showPassword.toString()"
                    class="absolute inset-y-0 right-0
                           flex items-center px-3
                           text-slate-400
                           hover:text-primary"
                >

                    <x-icon name="eye" />

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
            />

        </div>

        {{-- Botão de acesso --}}

        <x-primary-button
            class="w-full justify-center py-3"
        >

            Entrar no sistema

        </x-primary-button>

    </form>


    {{-- Orientação sobre acesso --}}

    <div class="mt-8 border-t border-border pt-6
                text-center">

        <p class="text-sm font-medium text-slate-600">

            Problemas com o acesso?

        </p>

        <p class="mt-1 text-sm text-muted">

            Entre em contato com o administrador
            do sistema.

        </p>

    </div>


    {{-- Aviso de segurança --}}

    <div class="mt-8 flex items-start gap-3
                rounded-lg border border-border
                bg-slate-50 p-4">

        <x-icon
            name="lock"
            class="mt-0.5 h-4 w-4 text-muted"
        />

        <p class="text-xs leading-relaxed text-muted">

            Ambiente de acesso restrito. As informações
            de saúde devem ser utilizadas exclusivamente
            para finalidades autorizadas.

        </p>

    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('privacy') }}"
            class="text-xs text-slate-500 hover:text-blue-600"> 
            Privacidade e proteção de dados
        </a>
    </div>

</x-guest-layout>