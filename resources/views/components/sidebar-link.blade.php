
@props([
    'href',
    'active' => false,
    'icon',
])

<a
    href="{{ $href }}"

    @if ($active)
        aria-current="page"
    @endif

    {{ $attributes->class([
        'relative flex items-center gap-3 rounded-lg px-3 py-3',
        'text-sm font-medium transition-colors',
        'focus-visible:outline-none focus-visible:ring-2',
        'focus-visible:ring-cyan-200',

        'bg-white/20 text-white' => $active,

        'text-blue-50 hover:bg-white/10 hover:text-white'
            => !$active,
    ]) }}
>

    @if ($active)
        <span class="absolute left-0 top-2 bottom-2
                     w-1 rounded-r-full bg-cyan-200"
              aria-hidden="true">
        </span>
    @endif

    <x-icon
        :name="$icon"
        class="h-5 w-5 shrink-0"
    />

    <span>{{ $slot }}</span>

</a>
