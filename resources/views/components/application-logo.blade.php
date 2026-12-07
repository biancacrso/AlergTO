
@props(['variant' => 'default'])

<div {{ $attributes->class(['inline-flex items-center gap-3']) }}>

    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-12 w-12 shrink-0"
         viewBox="0 0 64 64"
         fill="none"
         aria-hidden="true">

        {{-- Coração --}}
        <path
            d="M33 53 C24 47 5 34 5 19
               C5 5 22 1 32 14
               C43 1 59 6 59 20
               C59 23 58 26 57 28"
            stroke="{{ $variant === 'light' ? '#A5F3FC' : '#2563EB' }}"
            stroke-width="8"
            stroke-linecap="round"
            stroke-linejoin="round"
        />

        {{-- Cruz médica --}}
        <path
            d="M45 27 H53 V36 H62 V44
               H53 V53 H45 V44 H36
               V36 H45 Z"
            fill="{{ $variant === 'light' ? '#FFFFFF' : '#2563EB' }}"
        />

    </svg>

    <div class="text-2xl font-bold tracking-tight
                {{ $variant === 'light' ? 'text-white' : 'text-heading' }}">

        Alerg<span class="{{ $variant === 'light' ? 'text-cyan-200' : 'text-primary' }}">TO</span>

    </div>

</div>
