<div
    x-data="{
        open: @js(
            $errors->has('deletion_reason')
            || $errors->has('confirmation')
        ),
        reason: @js(old('deletion_reason', '')),
        confirmed: false
    }"
    class="app-card overflow-hidden border-red-200"
>

    {{-- Cabeçalho da seção --}}

    <div class="card-header">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 shrink-0
                        items-center justify-center
                        rounded-lg bg-red-50 text-red-600">

                <x-icon name="archive" />

            </div>

            <div>

                <h2 class="font-semibold text-red-800">
                    Gerenciamento do paciente
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Controle da disponibilidade do registro.
                </p>

            </div>

        </div>

    </div>


    {{-- Botão de abertura --}}

    <div class="card-body space-y-4">

        <p class="text-sm leading-relaxed text-muted">

            A inativação remove o paciente das consultas
            habituais do sistema, preservando seus dados
            e o histórico de alterações.

        </p>

        <button
            type="button"
            @click="open = true"
            class="inline-flex items-center gap-2
                   rounded-lg border border-red-200
                   px-4 py-2.5 text-sm font-medium
                   text-red-700 transition
                   hover:bg-red-50"
        >

            <x-icon name="archive" />

            Inativar paciente

        </button>

    </div>


    {{-- Modal de confirmação --}}

    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center
               justify-center overflow-y-auto
               bg-slate-900/50 p-4"
    >

        <div
            @click.outside="open = false"
            role="dialog"
            aria-modal="true"
            aria-labelledby="deactivate-title"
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
                            id="deactivate-title"
                            class="text-lg font-semibold
                                   text-heading"
                        >
                            Inativar paciente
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

                    <x-icon name="close" />

                </button>

            </div>


            {{-- Formulário --}}

            <form
                method="POST"
                action="{{ route(
                    'patients.destroy',
                    $patient
                ) }}"
            >

                @csrf

                @method('DELETE')


                <div class="space-y-5 p-6">

                    <p class="text-sm text-muted">

                        Você está prestes a inativar
                        o seguinte paciente:

                    </p>


                    {{-- Identificação do paciente --}}

                    <div class="rounded-lg
                                border border-border
                                bg-slate-50 p-4">

                        <p class="font-semibold text-heading">

                            {{ $patient->name }}

                        </p>

                        <p class="mt-1 text-xs text-muted">

                            CNS: {{ $patient->cns }}

                        </p>

                    </div>


                    {{-- Alerta --}}

                    <div class="rounded-lg
                                border border-red-200
                                bg-red-50 p-4">

                        <p class="text-sm
                                  leading-relaxed
                                  text-red-800">

                            O paciente deixará de aparecer
                            nas pesquisas. Seus dados e
                            registros clínicos serão
                            preservados.

                        </p>

                    </div>


                    {{-- Justificativa --}}

                    <div>

                        <x-input-label
                            for="deletion_reason"
                            value="Justificativa da inativação"
                            :required="true"
                        />

                        <textarea
                            id="deletion_reason"
                            name="deletion_reason"
                            x-model="reason"
                            rows="4"
                            maxlength="1000"
                            placeholder="Informe o motivo da inativação..."
                            class="block w-full rounded-lg
                                   border-slate-300 text-sm
                                   shadow-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                            required
                        ></textarea>

                        <div class="mt-1 text-right
                                    text-xs text-muted">

                            <span x-text="reason.length"></span>
                            /1000 caracteres

                        </div>

                        <x-input-error
                            :messages="$errors->get(
                                'deletion_reason'
                            )"
                        />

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
                                deste paciente.

                            </span>

                        </label>

                        <x-input-error
                            :messages="$errors->get(
                                'confirmation'
                            )"
                        />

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

                        Inativar paciente

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>