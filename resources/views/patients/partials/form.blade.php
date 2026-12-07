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
        :value="old('name', $patient->name ?? '')"
        placeholder="Informe o nome completo"
        maxlength="150"
        autocomplete="off"
        required
        autofocus
    />

    <x-input-error
        :messages="$errors->get('name')"
    />

</div>


<div class="grid grid-cols-1 gap-6 md:grid-cols-2">

    {{-- Cartão Nacional de Saúde --}}

    <div>

        <x-input-label
            for="cns"
            value="CNS"
            :required="true"
        />

        <x-text-input
            id="cns"
            name="cns"
            type="text"
            :value="old('cns', $patient->cns ?? '')"
            placeholder="Informe os 15 dígitos"
            maxlength="15"
            minlength="15"
            inputmode="numeric"
            pattern="[0-9]{15}"
            autocomplete="off"
            required
        />

        <p class="form-help">

            Cartão Nacional de Saúde.
            Informe somente números.

        </p>

        <x-input-error
            :messages="$errors->get('cns')"
        />

    </div>


    {{-- CPF --}}

    <div>

        <x-input-label
            for="cpf"
            value="CPF"
        />

        <x-text-input
            id="cpf"
            name="cpf"
            type="text"
            :value="old('cpf', $patient->cpf ?? '')"
            placeholder="Informe os 11 dígitos"
            maxlength="11"
            minlength="11"
            inputmode="numeric"
            pattern="[0-9]{11}"
            autocomplete="off"
        />

        <p class="form-help">

            Preenchimento opcional.
            Informe somente números.

        </p>

        <x-input-error
            :messages="$errors->get('cpf')"
        />

    </div>


    {{-- Data de nascimento --}}

    <div>

        <x-input-label
            for="birth_date"
            value="Data de nascimento"
            :required="true"
        />

        <x-text-input
            id="birth_date"
            name="birth_date"
            type="date"
            :value="old(
                'birth_date',
                isset($patient)
                    ? $patient->birth_date?->format('Y-m-d')
                    : ''
            )"
            :max="now()->format('Y-m-d')"
            required
        />

        <x-input-error
            :messages="$errors->get('birth_date')"
        />

    </div>


    {{-- Unidade de referência --}}

    <div>

        <x-input-label
            for="reference_unit_id"
            value="Unidade de referência"
        />

        <select
            id="reference_unit_id"
            name="reference_unit_id"
            class="block w-full rounded-lg
                   border-slate-300 text-sm
                   shadow-sm focus:border-primary-500
                   focus:ring-primary-500"
        >

            <option value="">

                Selecione uma unidade

            </option>

            @foreach ($healthUnits as $healthUnit)

                <option
                    value="{{ $healthUnit->id }}"

                    @selected(
                        old(
                            'reference_unit_id',
                            $patient->reference_unit_id ?? ''
                        ) == $healthUnit->id
                    )
                >

                    {{ $healthUnit->name }}

                </option>

            @endforeach

        </select>

        <p class="form-help">

            Preenchimento opcional.

        </p>

        <x-input-error
            :messages="$errors->get('reference_unit_id')"
        />

    </div>

</div>


{{-- Confirmação de possível duplicidade --}}

@if (session('possible_duplicate'))

    <div class="rounded-lg border border-amber-200
                bg-amber-50 p-4">

        <div class="flex items-start gap-3">

            <x-icon
                name="alert"
                class="text-amber-700"
            />

            <div class="flex-1">

                <h3 class="text-sm font-semibold
                           text-amber-800">

                    Possível paciente duplicado

                </h3>

                <p class="mt-2 text-sm text-amber-800">

                    Já existe um paciente com o mesmo
                    nome e data de nascimento.

                    Confira os dados antes de prosseguir.

                </p>

                <label class="mt-4 flex cursor-pointer
                              items-start gap-2">

                    <input
                        type="checkbox"
                        name="confirm_duplicate"
                        value="1"
                        class="mt-0.5 rounded
                               border-amber-300
                               text-primary
                               focus:ring-primary"
                        required
                    >

                    <span class="text-sm text-amber-900">

                        Confirmo que os dados foram
                        conferidos e desejo prosseguir.

                    </span>

                </label>

                <x-input-error
                    :messages="$errors->get('confirm_duplicate')"
                />

            </div>

        </div>

    </div>

@endif


<p class="text-xs text-muted">

    <span class="text-red-600">*</span>

    Campos de preenchimento obrigatório.

</p>