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
        'flex items-center gap-3 rounded-lg px-3 py-3',
        'text-sm font-medium transition-colors',
        'focus-visible:outline-none focus-visible:ring-2',
        'focus-visible:ring-primary-500',

        'bg-primary-50 text-primary-700' => $active,

        'text-slate-600 hover:bg-slate-100 hover:text-heading'
            => !$active,
    ]) }}
>

    <x-icon :name="$icon" />

    <span>{{ $slot }}</span>

</a>