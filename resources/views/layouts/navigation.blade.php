
<aside
    id="app-sidebar"

    :class="sidebarOpen
        ? 'translate-x-0'
        : '-translate-x-full'"

    class="fixed inset-y-0 left-0 z-50
           flex w-72 flex-col overflow-hidden
           bg-gradient-to-br from-primary-800
           to-primary-600 text-white
           transition-transform duration-200
           lg:translate-x-0"
>

    {{-- Elementos decorativos de fundo --}}

    <div class="pointer-events-none absolute inset-0
                overflow-hidden"
         aria-hidden="true">

        {{-- Molduras circulares superiores --}}

        <div class="absolute -right-16 -top-28
                    h-40 w-40 rounded-full
                    border border-white/10">
        </div>

        <div class="absolute -right-12 -top-24
                    h-32 w-32 rounded-full
                    border border-white/10">
        </div>

        {{-- Molduras circulares inferiores --}}

        <div class="absolute -bottom-24 -left-24
                    h-56 w-56 rounded-full
                    border border-white/10">
        </div>

        <div class="absolute -bottom-16 -left-16
                    h-40 w-40 rounded-full
                    border border-white/10">
        </div>

        {{-- Cruz médica --}}

        <svg class="absolute right-6 top-1/3
                    h-16 w-16 text-white opacity-10"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2.5"
             stroke-linecap="round">

            <path d="M12 4v16M4 12h16"/>

        </svg>

        {{-- Prancheta clínica --}}

        <svg class="absolute left-6 top-1/2
                    h-20 w-20 -rotate-12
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

        {{-- Estetoscópio --}}

        <svg class="absolute bottom-64 right-5
                    h-28 w-28 text-white opacity-10"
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

        {{-- Linha de sinais vitais --}}

        <svg class="absolute bottom-52 -left-12
                    w-48 text-white opacity-10"
             viewBox="0 0 320 100"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M0 50 H65 L80 30 L95 75
                     L115 10 L135 50 H320"/>

        </svg>

    </div>


    {{-- Identidade visual --}}

    <div class="relative z-10 flex h-24 shrink-0
                items-center justify-center
                border-b border-white/15 px-5">

        <a href="{{ route('patients.index') }}"
           class="flex items-center justify-center">

            <x-application-logo variant="light" />

        </a>

        {{-- Fechar menu em dispositivos móveis --}}

        <button
            type="button"
            @click="sidebarOpen = false"
            class="absolute right-2 top-2
                   rounded-lg p-1 text-blue-100
                   transition-colors
                   hover:bg-white/10 hover:text-white
                   lg:hidden"
            aria-label="Fechar menu"
        >

            <x-icon name="close" />

        </button>

    </div>


    {{-- Navegação principal --}}

    <nav class="relative z-10 min-h-0 flex-1
                space-y-8 overflow-y-auto px-4 py-6"
         aria-label="Menu principal">

        {{-- Área assistencial --}}

        <div>

            <p class="mb-3 px-3 text-xs font-semibold
                      uppercase tracking-wider
                      text-blue-200">

                Assistencial

            </p>

            <div class="space-y-1">

                <x-sidebar-link
                    :href="route('patients.index')"
                    :active="request()->routeIs(
                        'patients.*',
                        'dashboard'
                    )"
                    icon="users"
                >
                    Pacientes
                </x-sidebar-link>

                <x-sidebar-link
                    :href="route('substances.index')"
                    :active="request()->routeIs('substances.*')"
                    icon="pill"
                >
                    Substâncias
                </x-sidebar-link>

            </div>

        </div>


        {{-- Área administrativa --}}

        @if (auth()->user()->role === 'admin')

            <div>

                <p class="mb-3 px-3 text-xs font-semibold
                          uppercase tracking-wider
                          text-blue-200">

                    Administração

                </p>

                <div class="space-y-1">

                    <x-sidebar-link
                        :href="route('health-units.index')"
                        :active="request()->routeIs('health-units.*')"
                        icon="hospital"
                    >
                        Unidades de saúde
                    </x-sidebar-link>

                    <x-sidebar-link
                        :href="route('users.index')"
                        :active="request()->routeIs('users.*')"
                        icon="user-cog"
                    >
                        Usuários
                    </x-sidebar-link>

                    <x-sidebar-link
                        :href="route('audit-logs.index')"
                        :active="request()->routeIs('audit-logs.*')"
                        icon="clipboard"
                    >
                        Auditoria
                    </x-sidebar-link>

                </div>

            </div>

        @endif

    </nav>


    {{-- Rodapé do menu --}}

    <div class="relative z-10 shrink-0
                border-t border-white/15 p-4">

        {{-- Aviso de acesso restrito --}}

        <div class="mb-4 rounded-xl
                    border border-white/10
                    bg-white/10 p-3">

            <div class="flex items-center gap-2
                        text-xs font-semibold text-white">

                <x-icon
                    name="lock"
                    class="h-4 w-4 text-cyan-200"
                />

                Acesso restrito

            </div>

            <p class="mt-2 text-xs leading-relaxed
                      text-blue-100">

                Informações de saúde de uso exclusivo
                de usuários autorizados.

            </p>

        </div>


        {{-- Encerrar sessão --}}

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3
                       rounded-lg px-3 py-3 text-sm
                       font-medium text-blue-50
                       transition-colors
                       hover:bg-white/10 hover:text-white
                       focus-visible:outline-none
                       focus-visible:ring-2
                       focus-visible:ring-cyan-200"
            >

                <x-icon name="logout" />

                Sair do sistema

            </button>

        </form>

    </div>

</aside>
