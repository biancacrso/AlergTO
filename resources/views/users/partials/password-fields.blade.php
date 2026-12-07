<div
    x-data="{
        password: '',
        confirmation: '',
        showPassword: false,
        showConfirmation: false
    }"
    class="space-y-6"
>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


        {{-- Senha --}}

        <div>

            <x-input-label
                for="password"
                value="Senha"
                :required="true"
            />

            <div class="relative mt-1">

                <input
                    id="password"
                    name="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    x-model="password"
                    class="block w-full rounded-lg
                           border-slate-300 pr-12
                           text-sm shadow-sm
                           focus:border-primary-500
                           focus:ring-primary-500"
                    autocomplete="new-password"
                    minlength="12"
                    maxlength="72"
                    required
                />

                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword
                        ? 'Ocultar senha'
                        : 'Mostrar senha'"
                    :aria-pressed="showPassword"
                    class="absolute inset-y-0 right-0
                           flex items-center px-3
                           text-slate-500
                           hover:text-blue-600"
                >

                    <span x-text="showPassword ? 'Ocultar' : 'Ver'"
                          class="text-xs">
                    </span>

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>


        {{-- Confirmação de senha --}}

        <div>

            <x-input-label
                for="password_confirmation"
                value="Confirmar senha"
                :required="true"
            />

            <div class="relative mt-1">

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    x-bind:type="showConfirmation ? 'text' : 'password'"
                    x-model="confirmation"
                    class="block w-full rounded-lg
                           border-slate-300 pr-12
                           text-sm shadow-sm
                           focus:border-primary-500
                           focus:ring-primary-500"
                    autocomplete="new-password"
                    minlength="12"
                    maxlength="72"
                    required
                />

                <button
                    type="button"
                    @click="showConfirmation = !showConfirmation"
                    :aria-label="showConfirmation
                        ? 'Ocultar confirmação'
                        : 'Mostrar confirmação'"
                    :aria-pressed="showConfirmation"
                    class="absolute inset-y-0 right-0
                           flex items-center px-3
                           text-slate-500
                           hover:text-blue-600"
                >

                    <span
                        x-text="showConfirmation ? 'Ocultar' : 'Ver'"
                        class="text-xs"
                    ></span>

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />

        </div>

    </div>


    {{-- Requisitos da senha --}}

    <div class="rounded-lg border border-slate-200
                bg-slate-50 p-4">

        <h3 class="text-sm font-semibold text-heading">

            Requisitos da senha

        </h3>

        <div class="mt-3 space-y-2 text-sm">

            <div
                class="flex items-center gap-2"
                :class="password.length >= 12
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >

                <span x-text="password.length >= 12 ? '✓' : '○'"></span>

                Mínimo de 12 caracteres

            </div>


            <div
                class="flex items-center gap-2"
                :class="/[A-Z]/.test(password) && /[a-z]/.test(password)
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >

                <span
                    x-text="/[A-Z]/.test(password) && /[a-z]/.test(password)
                        ? '✓' : '○'"
                ></span>

                Letras maiúsculas e minúsculas

            </div>


            <div
                class="flex items-center gap-2"
                :class="/[0-9]/.test(password)
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >

                <span x-text="/[0-9]/.test(password) ? '✓' : '○'"></span>

                Pelo menos um número

            </div>


            <div
                class="flex items-center gap-2"
                :class="/[^\p{L}\p{N}\s]/u.test(password)
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >

                <span
                    x-text="/[^\p{L}\p{N}\s]/u.test(password)
                        ? '✓' : '○'"
                ></span>

                Pelo menos um caractere especial

            </div>


            <div
                class="flex items-center gap-2"
                :class="password !== '' && password === confirmation
                    ? 'text-emerald-600'
                    : 'text-slate-500'"
            >

                <span
                    x-text="password !== '' && password === confirmation
                        ? '✓' : '○'"
                ></span>

                As senhas coincidem

            </div>

        </div>

    </div>

</div>