@props([
    'value' => null,
    'required' => false,
])

<label {{ $attributes->class(['form-label']) }}>

    {{ $value ?? $slot }}

    @if ($required)
        <span class="text-red-600" aria-hidden="true">*</span>
    @endif

</label>