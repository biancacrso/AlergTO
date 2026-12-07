@props(['name'])

<svg
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    {{ $attributes->class(['h-5 w-5 shrink-0']) }}
>

    @switch($name)

        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            @break

        @case('pill')
            <path d="m10.5 20.5 10-10a4.95 4.95 0 0 0-7-7l-10 10a4.95 4.95 0 0 0 7 7Z"/>
            <path d="m8.5 8.5 7 7"/>
            @break

        @case('hospital')
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M12 6v6M9 9h6"/>
            <path d="M9 21v-6h6v6"/>
            @break

        @case('user-cog')
            <circle cx="9" cy="7" r="4"/>
            <path d="M2 21v-2a4 4 0 0 1 4-4h5"/>
            <circle cx="18" cy="17" r="3"/>
            <path d="M18 12v2M18 20v2M13 17h2M21 17h2"/>
            @break

        @case('clipboard')
            <rect x="5" y="4" width="14" height="18" rx="2"/>
            <rect x="9" y="2" width="6" height="4" rx="1"/>
            <path d="M9 11h6M9 15h6M9 19h4"/>
            @break

        @case('logout')
            <path d="M10 17l5-5-5-5"/>
            <path d="M15 12H3"/>
            <path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
            @break

        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break

        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break

        @case('search')
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-4-4"/>
            @break

        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break

        @case('edit')
            <path d="m16 3 5 5-12 12-6 1 1-6Z"/>
            <path d="m13 6 5 5"/>
            @break

        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            @break

        @case('archive')
            <rect x="3" y="3" width="18" height="5" rx="1"/>
            <path d="M5 8v13h14V8M10 12h4"/>
            @break

        @case('alert')
            <path d="m12 3 10 18H2L12 3Z"/>
            <path d="M12 9v4M12 17h.01"/>
            @break

        @case('check')
            <circle cx="12" cy="12" r="9"/>
            <path d="m8 12 3 3 5-6"/>
            @break

        @case('help')
            <circle cx="12" cy="12" r="9"/>
            <path d="M9 9a3 3 0 0 1 6 0c0 2-3 2-3 5"/>
            <path d="M12 17h.01"/>
            @break

        @case('arrow-left')
            <path d="m12 19-7-7 7-7M5 12h14"/>
            @break

        @case('lock')
            <rect x="5" y="10" width="14" height="11" rx="2"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            @break

    @endswitch

</svg>