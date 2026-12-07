@php

    $user = auth()->user();

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($name) => mb_strtoupper(
            mb_substr($name, 0, 1)
        ))
        ->implode('');

@endphp

<header class="sticky top-0 z-30 flex min-h-20
               items-center justify-between gap-4
               border-b border-border bg-white
               px-4 py-3 sm:px-6 lg:px-8">

    {{-- Unidade de saúde --}}

    <div class="flex min-w-0 items-center gap-3">

        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            :aria-expanded="sidebarOpen.toString()"
            aria-controls="app-sidebar"
            aria-label="Abrir menu"
            class="rounded-lg p-2 text-slate-600
                   hover:bg-slate-100 lg:hidden"
        >

            <x-icon name="menu" />

        </button>

        <div class="hidden h-10 w-10 shrink-0
                    items-center justify-center
                    rounded-lg bg-primary-50
                    text-primary sm:flex">

            <x-icon name="hospital" />

        </div>

        <div class="min-w-0">

            <p class="text-xs font-medium text-muted">

                Unidade de saúde

            </p>

            <p class="truncate text-sm font-semibold
                      text-heading">

                {{ $user->healthUnit?->name
                    ?? 'Unidade não vinculada' }}

            </p>

        </div>

    </div>


    {{-- Usuário autenticado --}}

    <div class="flex shrink-0 items-center gap-3">

        <div class="hidden text-right md:block">

            <p class="text-sm font-semibold text-heading">

                {{ $user->name }}

            </p>

            <p class="text-xs text-muted">

                {{ $user->role === 'admin'
                    ? 'Administrador'
                    : 'Profissional de saúde' }}

            </p>

        </div>

        <div
            title="{{ $user->name }}"
            class="flex h-10 w-10 items-center
                   justify-center rounded-full
                   bg-primary-100 text-sm
                   font-semibold text-primary-700"
        >

            {{ $initials }}

        </div>

    </div>

</header>