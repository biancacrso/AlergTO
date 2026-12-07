@php

    $item = $user ?? null;

    $isEditingSelf = $item !== null
    && $item->id === auth()->id();

    $roles = [
        'admin' => 'Administrador',
        'health_professional' => 'Profissional de saúde',
    ];

@endphp

<div class="space-y-6">

    {{-- Nome completo --}}

    <div>

        <x-input-label
            for="name"
            value="Nome completo"
            :required="true"
        />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $item?->name)"
            maxlength="150"
            placeholder="Informe o nome completo"
            autocomplete="off"
            required
            autofocus
        />

        <x-input-error
            :messages="$errors->get('name')"
            class="mt-2"
        />

    </div>


    {{-- E-mail --}}

    <div>

        <x-input-label
            for="email"
            value="E-mail"
            :required="true"
        />

        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-1 block w-full"
            :value="old('email', $item?->email)"
            maxlength="255"
            placeholder="usuario@exemplo.com.br"
            autocomplete="off"
            required
        />

        <p class="form-help mt-2">
            O e-mail será utilizado para acessar o sistema.
        </p>

        <x-input-error
            :messages="$errors->get('email')"
            class="mt-2"
        />

    </div>


    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


        {{-- Perfil de acesso --}}

        <div>

            <x-input-label
                for="role"
                value="Perfil de acesso"
                :required="true"
            />

        <select
            id="role"
            name="role"
            class="mt-1 block w-full rounded-lg
                border-slate-300 text-sm shadow-sm
                focus:border-primary-500
                focus:ring-primary-500
                disabled:cursor-not-allowed
                disabled:bg-slate-100"
            @disabled($isEditingSelf)
            required
        >

            <option value="">
                Selecione o perfil
            </option>

            @foreach ($roles as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old('role', $item?->role) === $value
                    )
                >
                    {{ $label }}
                </option>

            @endforeach

        </select>

        @if ($isEditingSelf)

            <input
                type="hidden"
                name="role"
                value="{{ $item->role }}"
            />

            <p class="form-help mt-2">

                Não é possível alterar seu próprio perfil de acesso.

            </p>

        @endif

            <x-input-error
                :messages="$errors->get('role')"
                class="mt-2"
            />

        </div>


        {{-- Unidade de saúde --}}

        <div>

            <x-input-label
                for="health_unit_id"
                value="Unidade de saúde"
                :required="true"
            />

            <select
                id="health_unit_id"
                name="health_unit_id"
                class="mt-1 block w-full rounded-lg
                       border-slate-300 text-sm shadow-sm
                       focus:border-primary-500
                       focus:ring-primary-500"
                required
            >

                <option value="">
                    Selecione a unidade
                </option>

                @foreach ($healthUnits as $healthUnit)

                    <option
                        value="{{ $healthUnit->id }}"
                        @selected(
                            old(
                                'health_unit_id',
                                $item?->health_unit_id
                            ) == $healthUnit->id
                        )
                    >
                        {{ $healthUnit->name }}
                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('health_unit_id')"
                class="mt-2"
            />

        </div>

    </div>


    {{-- Registro profissional --}}

    <div>

        <x-input-label
            for="professional_registry"
            value="Registro profissional"
        />

        <x-text-input
            id="professional_registry"
            name="professional_registry"
            type="text"
            class="mt-1 block w-full"
            :value="old(
                'professional_registry',
                $item?->professional_registry
            )"
            maxlength="30"
            placeholder="Ex.: COREN-TO 000000"
        />

        <p class="form-help mt-2">
            Informe o registro profissional,
            quando aplicável.
        </p>

        <x-input-error
            :messages="$errors->get('professional_registry')"
            class="mt-2"
        />

    </div>

</div>