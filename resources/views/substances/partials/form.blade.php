@php

    $item = $substance ?? null;

    $categories = [
        'medication' => 'Medicamento',
        'food' => 'Alimento',
        'environmental' => 'Ambiental',
        'latex' => 'Látex',
        'other' => 'Outra',
    ];

@endphp


<div class="space-y-6">


    {{-- Nome da substância --}}

    <div>

        <x-input-label
            for="name"
            value="Nome da substância"
            :required="true"
        />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $item?->name)"
            maxlength="150"
            placeholder="Ex.: Clorexidina"
            required
            autofocus
        />

        <p class="form-help mt-2">

            Utilize uma nomenclatura clara e padronizada.

        </p>

        <x-input-error
            :messages="$errors->get('name')"
            class="mt-2"
        />

    </div>


    {{-- Categoria --}}

    <div>

        <x-input-label
            for="category"
            value="Categoria"
            :required="true"
        />

        <select
            id="category"
            name="category"
            class="mt-1 block w-full rounded-lg
                   border-slate-300 text-sm shadow-sm
                   focus:border-primary-500
                   focus:ring-primary-500"
            required
        >

            <option value="">

                Selecione uma categoria

            </option>

            @foreach ($categories as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old('category', $item?->category)
                            === $value
                    )
                >

                    {{ $label }}

                </option>

            @endforeach

        </select>

        <x-input-error
            :messages="$errors->get('category')"
            class="mt-2"
        />

    </div>


    {{-- Descrição --}}

    <div
        x-data="{
            description: @js(
                old('description', $item?->description ?? '')
            )
        }"
    >

        <x-input-label
            for="description"
            value="Descrição"
        />

        <textarea
            id="description"
            name="description"
            x-model="description"
            rows="5"
            maxlength="2000"
            placeholder="Informe detalhes complementares sobre a substância..."
            class="mt-1 block w-full rounded-lg
                   border-slate-300 text-sm shadow-sm
                   focus:border-primary-500
                   focus:ring-primary-500"
        >{{ old('description', $item?->description) }}</textarea>

        <div class="mt-2 flex flex-wrap
                    items-center justify-between gap-2">

            <p class="text-xs text-muted">

                Campo opcional.

            </p>

            <p class="text-xs text-muted">

                <span x-text="description.length"></span>
                /2000 caracteres

            </p>

        </div>

        <x-input-error
            :messages="$errors->get('description')"
            class="mt-2"
        />

    </div>

</div>