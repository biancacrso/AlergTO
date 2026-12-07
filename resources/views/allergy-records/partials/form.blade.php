@php

    $record = $allergyRecord ?? null;

    $reactionTypes = [
        'allergy' => 'Alergia',
        'intolerance' => 'Intolerância',
        'other_adverse_reaction' => 'Outra reação adversa',
    ];

    $severities = [
        'mild' => 'Leve',
        'moderate' => 'Moderada',
        'severe' => 'Grave',
        'unknown' => 'Desconhecida',
    ];

    $confirmations = [
        'confirmed' => 'Confirmada',
        'suspected' => 'Suspeita',
        'unconfirmed' => 'Não confirmada',
    ];

    $sources = [
        'patient' => 'Paciente',
        'family' => 'Familiar',
        'clinical_document' => 'Documento clínico',
    ];

    $categories = [
        'medication' => 'Medicamento',
        'food' => 'Alimento',
        'environmental' => 'Ambiental',
        'latex' => 'Látex',
        'other' => 'Outra',
    ];

    $selectClass = 'block w-full rounded-lg
                    border-slate-300 text-sm shadow-sm
                    focus:border-primary-500
                    focus:ring-primary-500';

@endphp


<div class="space-y-6">

    {{-- Substância --}}

    <div>

        <x-input-label
            for="substance_id"
            value="Substância"
            :required="true"
        />

        @if ($record)

            {{-- Na edição, a substância não será alterada --}}

            <div class="mt-1 rounded-lg border
                        border-border bg-slate-50 p-3
                        text-sm font-medium">

                {{ $record->substance?->name
                    ?? 'Substância indisponível' }}

            </div>

            <p class="form-help">

                Para corrigir uma substância incorreta,
                inative o registro e realize um novo cadastro.

            </p>

        @else

            <select
                id="substance_id"
                name="substance_id"
                class="{{ $selectClass }}"
                required
            >

                <option value="">
                    Selecione uma substância
                </option>

                @foreach ($substances as $substance)

                    <option
                        value="{{ $substance->id }}"
                        @selected(
                            old('substance_id') == $substance->id
                        )
                    >

                        {{ $substance->name }}

                        — {{ $categories[$substance->category]
                            ?? 'Outra' }}

                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('substance_id')"
            />

            <p class="form-help">

                Selecione a substância relacionada
                à reação apresentada pelo paciente.

            </p>

        @endif

    </div>


    {{-- Tipo de reação, gravidade, confirmação e fonte --}}

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

        {{-- Tipo de reação --}}

        <div>

            <x-input-label
                for="reaction_type"
                value="Tipo de reação"
                :required="true"
            />

            <select
                id="reaction_type"
                name="reaction_type"
                class="{{ $selectClass }}"
                required
            >

                <option value="">
                    Selecione o tipo de reação
                </option>

                @foreach ($reactionTypes as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected(
                            old(
                                'reaction_type',
                                $record?->reaction_type
                            ) === $value
                        )
                    >

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('reaction_type')"
            />

        </div>


        {{-- Gravidade --}}

        <div>

            <x-input-label
                for="severity"
                value="Gravidade"
                :required="true"
            />

            <select
                id="severity"
                name="severity"
                class="{{ $selectClass }}"
                required
            >

                <option value="">
                    Selecione a gravidade
                </option>

                @foreach ($severities as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected(
                            old(
                                'severity',
                                $record?->severity
                            ) === $value
                        )
                    >

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('severity')"
            />

        </div>


        {{-- Confirmação --}}

        <div>

            <x-input-label
                for="confirmation"
                value="Confirmação"
                :required="true"
            />

            <select
                id="confirmation"
                name="confirmation"
                class="{{ $selectClass }}"
                required
            >

                <option value="">
                    Selecione a confirmação
                </option>

                @foreach ($confirmations as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected(
                            old(
                                'confirmation',
                                $record?->confirmation
                            ) === $value
                        )
                    >

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('confirmation')"
            />

        </div>


        {{-- Fonte da informação --}}

        <div>

            <x-input-label
                for="source"
                value="Fonte da informação"
                :required="true"
            />

            <select
                id="source"
                name="source"
                class="{{ $selectClass }}"
                required
            >

                <option value="">
                    Selecione a fonte
                </option>

                @foreach ($sources as $value => $label)

                    <option
                        value="{{ $value }}"
                        @selected(
                            old(
                                'source',
                                $record?->source
                            ) === $value
                        )
                    >

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('source')"
            />

        </div>

    </div>


    {{-- Manifestações clínicas --}}

    <div>

        <x-input-label
            for="manifestations"
            value="Manifestações clínicas"
            :required="true"
        />

        <textarea
            id="manifestations"
            name="manifestations"
            rows="4"
            maxlength="3000"
            class="{{ $selectClass }}"
            placeholder="Descreva os sinais e sintomas apresentados..."
            required
        >{{ old('manifestations', $record?->manifestations) }}</textarea>

        <x-input-error
            :messages="$errors->get('manifestations')"
        />

        <p class="form-help">

            Descreva as manifestações relacionadas à reação.
            Limite de 3000 caracteres.

        </p>

    </div>


    {{-- Observações --}}

    <div>

        <x-input-label
            for="notes"
            value="Observações"
        />

        <textarea
            id="notes"
            name="notes"
            rows="3"
            maxlength="3000"
            class="{{ $selectClass }}"
            placeholder="Informações complementares, se necessário..."
        >{{ old('notes', $record?->notes) }}</textarea>

        <x-input-error
            :messages="$errors->get('notes')"
        />

        <p class="form-help">

            Campo opcional. Limite de 3000 caracteres.

        </p>

    </div>


    <p class="text-xs text-muted">

        <span class="text-red-600">*</span>

        Campos de preenchimento obrigatório.

    </p>

</div>