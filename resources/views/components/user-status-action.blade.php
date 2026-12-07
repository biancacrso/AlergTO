@props(['user'])

@if ($user->id === auth()->id())

    {{-- Proteção da própria conta --}}

    <button
        type="button"
        disabled
        title="Você não pode inativar sua própria conta"
        aria-label="Inativação indisponível"
        class="inline-flex items-center
               justify-center rounded-lg
               border border-slate-200
               bg-slate-100 p-2
               text-slate-300
               cursor-not-allowed"
    >

        <x-icon
            name="archive"
            class="h-4 w-4"
        />

    </button>

@else

    <div
        x-data="{ open: false }"
        @keydown.escape.window="open = false"
    >

        {{-- Botão de ação --}}

        <button
            type="button"
            @click="open = true"
            title="{{ $user->is_active
                ? 'Inativar usuário'
                : 'Reativar usuário' }}"
            aria-label="{{ $user->is_active
                ? 'Inativar usuário'
                : 'Reativar usuário' }}"
            @class([
                'inline-flex items-center',
                'justify-center rounded-lg',
                'border p-2 transition',

                'border-red-300 bg-red-50 text-red-600 hover:bg-red-100'
                    => $user->is_active,

                'border-emerald-300 bg-emerald-50 text-emerald-600 hover:bg-emerald-100'
                    => !$user->is_active,
            ])
        >

            <x-icon
                :name="$user->is_active ? 'archive' : 'check'"
                class="h-4 w-4"
            />

        </button>


        {{-- Janela de confirmação --}}

        <template x-teleport="body">

            <div
                x-show="open"
                x-transition.opacity
                style="display: none;"
                class="fixed inset-0 z-50
                       flex items-center justify-center
                       bg-slate-900/50 p-4"
                @click.self="open = false"
            >

                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="status-title-{{ $user->id }}"
                    class="w-full max-w-md
                           overflow-hidden rounded-xl
                           bg-white shadow-xl"
                >

                    {{-- Cabeçalho --}}

                    <div class="flex items-center
                                justify-between
                                border-b border-slate-200 p-5">

                        <div class="flex items-center gap-3">

                            <div
                                @class([
                                    'flex h-11 w-11 shrink-0',
                                    'items-center justify-center',
                                    'rounded-full',

                                    'bg-red-100 text-red-600'
                                        => $user->is_active,

                                    'bg-emerald-100 text-emerald-600'
                                        => !$user->is_active,
                                ])
                            >

                                <x-icon
                                    :name="$user->is_active
                                        ? 'alert'
                                        : 'check'"
                                />

                            </div>

                            <h2
                                id="status-title-{{ $user->id }}"
                                class="font-semibold text-heading"
                            >

                                {{ $user->is_active
                                    ? 'Inativar usuário'
                                    : 'Reativar usuário' }}

                            </h2>

                        </div>

                        <button
                            type="button"
                            @click="open = false"
                            aria-label="Fechar"
                            class="text-xl text-slate-500
                                   hover:text-slate-700"
                        >

                            &times;

                        </button>

                    </div>


                    {{-- Conteúdo --}}

                    <div class="space-y-4 p-5">

                        <p class="text-sm text-slate-600">

                            Deseja realmente
                            {{ $user->is_active
                                ? 'inativar'
                                : 'reativar' }}
                            o usuário abaixo?

                        </p>

                        <div class="space-y-2 rounded-lg
                                    border border-slate-200
                                    bg-slate-50 p-4">

                            <p class="font-semibold text-heading">

                                {{ $user->name }}

                            </p>

                            <p class="text-sm text-muted">

                                {{ $user->email }}

                            </p>

                            <p class="text-sm text-muted">

                                {{ $user->healthUnit?->name
                                    ?? 'Unidade não vinculada' }}

                            </p>

                            <div class="flex flex-wrap gap-2">

                                <x-user-role
                                    :role="$user->role"
                                />

                                <x-user-status
                                    :active="$user->is_active"
                                />

                            </div>

                        </div>

                        @if ($user->is_active)

                            <p class="text-sm leading-relaxed
                                      text-slate-600">

                                O usuário perderá o acesso ao sistema.
                                Todos os registros assistenciais e
                                históricos vinculados a ele serão
                                preservados.

                            </p>

                        @else

                            <p class="text-sm leading-relaxed
                                      text-slate-600">

                                O usuário poderá voltar a acessar
                                o sistema utilizando suas
                                credenciais de acesso.

                            </p>

                        @endif

                        <p class="text-xs text-muted">

                            Esta operação será registrada
                            na auditoria do sistema.

                        </p>

                    </div>


                    {{-- Formulário e ações --}}

                    <form
                        method="POST"
                        action="{{ route('users.status', $user) }}"
                        class="flex justify-end gap-3
                               border-t border-slate-200 p-5"
                    >

                        @csrf

                        @method('PATCH')

                        <button
                            type="button"
                            @click="open = false"
                            class="btn-secondary"
                        >

                            Cancelar

                        </button>

                        <button
                            type="submit"
                            @class([
                                'inline-flex items-center',
                                'justify-center rounded-lg',
                                'px-4 py-2.5 text-sm',
                                'font-medium text-white',
                                'transition',

                                'bg-red-600 hover:bg-red-700'
                                    => $user->is_active,

                                'bg-emerald-600 hover:bg-emerald-700'
                                    => !$user->is_active,
                            ])
                        >

                            {{ $user->is_active
                                ? 'Inativar usuário'
                                : 'Reativar usuário' }}

                        </button>

                    </form>

                </div>

            </div>

        </template>

    </div>

@endif