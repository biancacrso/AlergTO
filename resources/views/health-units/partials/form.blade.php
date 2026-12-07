@php

    $item = $healthUnit ?? null;

    $types = [
        'hospital' => 'Hospital',
        'ubs' => 'UBS',
        'upa' => 'UPA',
        'other' => 'Outra',
    ];

@endphp

<div class="space-y-6">

    {{-- Nome da unidade --}}

    <div>

        <x-input-label
            for="name"
            value="Nome da unidade"
            :required="true"
        />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $item?->name)"
            maxlength="150"
            placeholder="Ex.: Hospital Regional de Porto Nacional"
            required
            autofocus
        />

        <p class="form-help mt-2">
            Informe o nome oficial da unidade de saúde.
        </p>

        <x-input-error
            :messages="$errors->get('name')"
            class="mt-2"
        />

    </div>


    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Tipo de unidade --}}

        <div>

            <x-input-label
                for="type"
                value="Tipo de unidade"
                :required="true"
            />

            <select
                id="type"
                name="type"
                class="mt-1 block w-full rounded-lg
                       border-slate-300 text-sm shadow-sm
                       focus:border-primary-500
                       focus:ring-primary-500"
                required
            >

                <option value="">
                    Selecione o tipo
                </option>

                @foreach ($types as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected(
                            old('type', $item?->type) === $value
                        )
                    >
                        {{ $label }}
                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('type')"
                class="mt-2"
            />

        </div>


        {{-- Município --}}

        <div>

            <x-input-label
                for="city"
                value="Município"
                :required="true"
            />

            <x-text-input
                id="city"
                name="city"
                type="text"
                class="mt-1 block w-full"
                :value="old('city', $item?->city)"
                maxlength="100"
                placeholder="Ex.: Porto Nacional"
                required
            />

            <x-input-error
                :messages="$errors->get('city')"
                class="mt-2"
            />

        </div>

    </div>

</div>