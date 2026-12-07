@props(['substance'])

<div
    x-data="{
        open: @js(
            (string) old('deactivation_substance_id') ===
            (string) $substance->id &&
            ($errors->has('deletion_reason') ||
             $errors->has('confirmation'))
        ),
        reason: @js(
            (string) old('deactivation_substance_id') ===
            (string) $substance->id
                ? old('deletion_reason', '')
                : ''
        ),
        confirmed: false,
        submitting: false
    }"
    @keydown.escape.window="if (!submitting) open = false"
>

    {{-- Botão de inativação --}}

    <button
        type="button"
        @click="open = true"
        title="Inativar substância"
        aria-label="Inativar {{ $substance->name }}"
        class="inline-flex items-center
               justify-center rounded-lg
               border border-red-300
               bg-red-50 p-2 text-red-600
               transition hover:bg-red-100
               hover:border-red-400"
    >

        <x-icon
            name="archive"
            class="h-4 w-4"
        />

    </button>


    {{-- Janela de confirmação --}}

    <template x-teleport="body">

        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50
                   flex items-center justify-center
                   overflow-y-auto p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="deactivate-title-{{ $substance->id }}"
        >

            {{-- Fundo da janela --}}

            <div
                class="absolute inset-0
                       bg-slate-900/50"
                @click="if (!submitting) open = false"
            ></div>


            {{-- Conteúdo da janela --}}

            <div
                x-show="open"
                x-transition
                class="relative z-10 w-full max-w-lg
                       max-h-[90vh] overflow-y-auto
                       rounded-xl bg-white shadow-xl"
            >

                {{-- Cabeçalho --}}

                <div class="flex items-start gap-3
                            border-b border-slate-200 p-6">

                    <div class="flex h-12 w-12 shrink-0
                                items-center justify-center
                                rounded-full bg-red-100
                                text-red-600">

                        <x-icon name="alert" />

                    </div>

                    <div class="flex-1">

                        <h2
                            id="deactivate-title-{{ $substance->id }}"
                            class="text-lg font-semibold
                                   text-heading"
                        >

                            Inativar substância

                        </h2>

                        <p class="mt-1 text-sm text-muted">

                            Confirme a operação antes
                            de continuar.

                        </p>

                    </div>

                    <button
                        type="button"
                        @click="open = false"
                        :disabled="submitting"
                        aria-label="Fechar"
                        class="text-slate-400
                               hover:text-slate-600"
                    >

                        <span class="text-2xl">&times;</span>

                    </button>

                </div>


                {{-- Formulário --}}

                <form
                    method="POST"
                    action="{{ route('substances.destroy', $substance) }}"
                    @submit="submitting = true"
                >

                    @csrf

                    @method('DELETE')

                    <input
                        type="hidden"
                        name="deactivation_substance_id"
                        value="{{ $substance->id }}"
                    />


                    <div class="space-y-5 p-6">


                        {{-- Substância selecionada --}}

                        <div class="rounded-lg border
                                    border-slate-200
                                    bg-slate-50 p-4">

                            <p class="text-xs text-muted">

                                Substância selecionada

                            </p>

                            <p class="mt-1 font-semibold
                                      text-heading">

                                {{ $substance->name }}

                            </p>

                            <div class="mt-2 flex flex-wrap
                                        items-center gap-2">

                                <x-substance-category
                                    :category="$substance->category"
                                />

                                <span class="text-xs text-muted">

                                    {{ $substance->allergy_records_count ?? 0 }}
                                    registro(s) ativo(s)
                                    vinculado(s)

                                </span>

                            </div>

                        </div>


                        {{-- Aviso --}}

                        <div class="rounded-lg border
                                    border-amber-200
                                    bg-amber-50 p-4">

                            <div class="flex items-start gap-3">

                                <x-icon
                                    name="alert"
                                    class="mt-0.5 shrink-0
                                           text-amber-600"
                                />

                                <div>

                                    <h3 class="text-sm font-semibold
                                               text-amber-800">

                                        Atenção

                                    </h3>

                                    <p class="mt-2 text-sm
                                              leading-relaxed
                                              text-amber-800">

                                        A substância não estará
                                        mais disponível para
                                        novos registros de alergias.

                                        Os registros clínicos
                                        existentes serão preservados.

                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- Justificativa --}}

                        <div>

                            <x-input-label
                                for="reason-{{ $substance->id }}"
                                value="Justificativa da inativação"
                                :required="true"
                            />

                            <textarea
                                id="reason-{{ $substance->id }}"
                                name="deletion_reason"
                                x-model="reason"
                                rows="4"
                                maxlength="1000"
                                required
                                placeholder="Informe o motivo da inativação..."
                                class="mt-1 block w-full
                                       rounded-lg border-slate-300
                                       text-sm shadow-sm
                                       focus:border-red-400
                                       focus:ring-red-400"
                            ></textarea>

                            <div class="mt-2 text-right
                                        text-xs text-muted">

                                <span x-text="reason.length"></span>
                                /1000 caracteres

                            </div>

                            @if ((string) old('deactivation_substance_id') === (string) $substance->id)

                                <x-input-error
                                    :messages="$errors->get('deletion_reason')"
                                    class="mt-2"
                                />

                            @endif

                        </div>


                        {{-- Confirmação --}}

                        <div>

                            <label class="flex cursor-pointer
                                          items-start gap-3">

                                <input
                                    type="checkbox"
                                    name="confirmation"
                                    value="1"
                                    x-model="confirmed"
                                    required
                                    class="mt-1 rounded
                                           border-slate-300
                                           text-red-600
                                           focus:ring-red-500"
                                />

                                <span class="text-sm
                                             leading-relaxed
                                             text-slate-600">

                                    Confirmo a inativação desta
                                    substância e estou ciente
                                    das consequências da operação.

                                </span>

                            </label>

                            @if ((string) old('deactivation_substance_id') === (string) $substance->id)

                                <x-input-error
                                    :messages="$errors->get('confirmation')"
                                    class="mt-2"
                                />

                            @endif

                        </div>

                    </div>


                    {{-- Ações --}}

                    <div class="flex flex-col-reverse gap-3
                                border-t border-slate-200
                                px-6 py-4 sm:flex-row
                                sm:justify-end">

                        <button
                            type="button"
                            @click="open = false"
                            :disabled="submitting"
                            class="btn-secondary justify-center"
                        >

                            Cancelar

                        </button>

                        <button
                            type="submit"
                            :disabled="!confirmed ||
                                       reason.trim().length === 0 ||
                                       submitting"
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

                            <span
                                x-text="submitting
                                    ? 'Inativando...'
                                    : 'Inativar substância'"
                            ></span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </template>

</div>