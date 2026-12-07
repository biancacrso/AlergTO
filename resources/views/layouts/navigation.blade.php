<aside
    id="app-sidebar"

    :class="sidebarOpen
        ? 'translate-x-0'
        : '-translate-x-full'"

    class="fixed inset-y-0 left-0 z-50
           flex w-72 flex-col border-r
           border-border bg-white
           transition-transform duration-200
           lg:translate-x-0"
>

    {{-- Identidade visual --}}

    <div class="flex h-24 shrink-0 items-center
                justify-between border-b
                border-border px-5">

        <a href="{{ route('patients.index') }}">

            <x-application-logo />

        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="rounded-lg p-1 text-slate-500
                   hover:bg-slate-100 lg:hidden"
            aria-label="Fechar menu"
        >

            <x-icon name="close" />

        </button>

    </div>


    {{-- Navegação principal --}}

    <nav class="flex-1 space-y-8 overflow-y-auto
                px-4 py-6"
         aria-label="Menu principal">

        {{-- Área assistencial --}}

        <div>

            <p class="mb-3 px-3 text-xs font-semibold
                      uppercase tracking-wider
                      text-slate-400">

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
                          text-slate-400">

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

    <div class="border-t border-border p-4">

        <div class="mb-4 rounded-lg bg-slate-50 p-3">

            <div class="flex items-center gap-2
                        text-xs font-medium text-slate-600">

                <x-icon name="lock" class="h-4 w-4" />

                Acesso restrito

            </div>

            <p class="mt-2 text-xs leading-relaxed
                      text-muted">

                Informações de saúde de uso exclusivo
                de usuários autorizados.

            </p>

        </div>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3
                       rounded-lg px-3 py-3 text-sm
                       font-medium text-slate-600
                       transition-colors hover:bg-red-50
                       hover:text-red-700"
            >

                <x-icon name="logout" />

                Sair do sistema

            </button>

        </form>

    </div>

</aside>