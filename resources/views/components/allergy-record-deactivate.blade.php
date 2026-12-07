@props(['record'])

<div
    x-data="{
        open: @js(
            (string) old('deactivation_record_id')
                === (string) $record->id
            && (
                $errors->has('deletion_reason')
                || $errors->has('confirmation')
            )
        ),
        reason: @js(
            (string) old('deactivation_record_id')
                === (string) $record->id
            ? old('deletion_reason', '')
            : ''
        ),
        confirmed: false
    }"
>

    {{-- Botão de inativação --}}

    <button
        type="button"
        @click="open = true"
        class="inline-flex items-center justify-center
               gap-2 rounded-lg border border-red-300
               bg-red-50 px-4 py-2.5 text-sm
               font-medium text-red-600
               transition hover:bg-red-100
               hover:border-red-400"
    >

        <x-icon name="archive" class="h-4 w-4" />

        Inativar registro

    </button>


    {{-- Modal de confirmação --}}

    <template x-teleport="body">

        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="open = false"
            class="fixed inset-0 z-50 flex
                   items-center justify-center
                   overflow-y-auto bg-slate-900/50 p-4"
        >

            <div
                @click.outside="open = false"
                role="dialog"
                aria-modal="true"
                aria-labelledby="deactivate-allergy-{{ $record->id }}"
                class="w-full max-w-lg max-h-[90vh]
                       overflow-y-auto rounded-xl
                       bg-white shadow-xl"
            >

                {{-- Cabeçalho do modal --}}

                <div class="flex items-center
                            justify-between gap-3
                            border-b border-border p-5">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11
                                    shrink-0 items-center
                                    justify-center rounded-full
                                    bg-red-100 text-red-600">

                            <x-icon name="alert" />

                        </div>

                        <div>

                            <h2
                                id="deactivate-allergy-{{ $record->id }}"
                                class="text-lg font-semibold
                                       text-heading"
                            >

                                Inativar registro de alergia

                            </h2>

                            <p class="text-xs text-muted">

                                Confirmação de operação

                            </p>

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Fechar"
                        class="rounded-md p-2
                               text-slate-500
                               hover:bg-slate-100"
                    >

                        <span aria-hidden="true">
                            &times;
                        </span>

                    </button>

                </div>


                {{-- Formulário --}}

                <form
                    method="POST"
                    action="{{ route(
                        'patients.allergy-records.destroy',
                        [$record->patient_id, $record->id]
                    ) }}"
                >

                    @csrf

                    @method('DELETE')

                    <input
                        type="hidden"
                        name="deactivation_record_id"
                        value="{{ $record->id }}"
                    >


                    <div class="space-y-5 p-6">

                        {{-- Identificação do registro --}}

                        <div class="space-y-3 rounded-lg
                                    border border-border
                                    bg-slate-50 p-4">

                            <div>

                                <p class="text-xs text-muted">

                                    Paciente

                                </p>

                                <p class="font-semibold
                                          text-heading">

                                    {{ $record->patient->name }}

                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-muted">

                                    Substância

                                </p>

                                <p class="font-semibold
                                          text-heading">

                                    {{ $record->substance?->name
                                        ?? 'Substância indisponível' }}

                                </p>

                            </div>

                        </div>


                        {{-- Alerta --}}

                        <div class="rounded-lg
                                    border border-red-200
                                    bg-red-50 p-4">

                            <p class="text-sm leading-relaxed
                                      text-red-800">

                                O registro deixará de aparecer
                                entre as alergias ativas.

                                As informações originais e o
                                histórico de alterações serão
                                preservados.

                            </p>

                        </div>


                        {{-- Justificativa --}}

                        <div>

                            <x-input-label
                                for="deletion_reason_{{ $record->id }}"
                                value="Justificativa da inativação"
                                :required="true"
                            />

                            <textarea
                                id="deletion_reason_{{ $record->id }}"
                                name="deletion_reason"
                                x-model="reason"
                                rows="4"
                                maxlength="1000"
                                placeholder="Informe o motivo da inativação..."
                                class="block w-full rounded-lg
                                       border-slate-300 text-sm
                                       shadow-sm
                                       focus:border-red-500
                                       focus:ring-red-500"
                                required
                            ></textarea>

                            <div class="mt-1 text-right
                                        text-xs text-muted">

                                <span x-text="reason.length"></span>
                                /1000 caracteres

                            </div>

                            @if (
                                (string) old('deactivation_record_id')
                                    === (string) $record->id
                            )

                                <x-input-error
                                    :messages="$errors->get(
                                        'deletion_reason'
                                    )"
                                />

                            @endif

                        </div>


                        {{-- Confirmação obrigatória --}}

                        <div>

                            <label class="flex cursor-pointer
                                          items-start gap-3">

                                <input
                                    type="checkbox"
                                    name="confirmation"
                                    value="1"
                                    x-model="confirmed"
                                    class="mt-0.5 rounded
                                           border-slate-300
                                           text-red-600
                                           focus:ring-red-500"
                                    required
                                >

                                <span class="text-sm
                                             text-slate-700">

                                    Confirmo a inativação
                                    deste registro clínico.

                                </span>

                            </label>

                            @if (
                                (string) old('deactivation_record_id')
                                    === (string) $record->id
                            )

                                <x-input-error
                                    :messages="$errors->get(
                                        'confirmation'
                                    )"
                                />

                            @endif

                        </div>

                    </div>


                    {{-- Ações do modal --}}

                    <div class="flex flex-col-reverse
                                gap-3 border-t border-border
                                px-6 py-4 sm:flex-row
                                sm:justify-end">

                        <button
                            type="button"
                            @click="open = false"
                            class="btn-secondary justify-center"
                        >

                            Cancelar

                        </button>

                        <button
                            type="submit"
                            :disabled="!confirmed
                                || !reason.trim()
                                || reason.length > 1000"
                            class="inline-flex items-center
                                   justify-center gap-2
                                   rounded-lg bg-red-600
                                   px-4 py-2.5 text-sm
                                   font-medium text-white
                                   transition hover:bg-red-700
                                   disabled:cursor-not-allowed
                                   disabled:opacity-50"
                        >

                            <x-icon name="archive" />

                            Inativar registro

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </template>

</div>