<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Usuários"
        description="Gerencie os usuários e as permissões de acesso ao AlergTO."
    >

        <x-slot name="actions">

            <a
                href="{{ route('users.create') }}"
                class="btn-primary"
            >

                <x-icon name="plus" />

                Novo usuário

            </a>

        </x-slot>

    </x-page-header>

    @error('status')

    <div class="mb-6 rounded-lg border
                border-red-200 bg-red-50 p-4">

        <div class="flex items-center gap-3">

            <x-icon
                name="alert"
                class="shrink-0 text-red-600"
            />

            <p class="text-sm text-red-800">

                {{ $message }}

            </p>

        </div>

    </div>

    @enderror

    {{-- Listagem de usuários --}}

    <div class="app-card overflow-hidden">

        <div class="card-header">

            <div>

                <h2 class="font-semibold text-heading">

                    Usuários cadastrados

                </h2>

                <p class="mt-1 text-sm text-muted">

                    {{ $users->total() }}
                    usuário(s) cadastrado(s).

                </p>

            </div>

        </div>


        @if ($users->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-border
                                  bg-slate-50">

                        <tr>

                            <th scope="col"
                                class="px-6 py-3 font-medium text-muted">

                                Usuário

                            </th>

                            <th scope="col"
                                class="px-6 py-3 font-medium text-muted">

                                Perfil de acesso

                            </th>

                            <th scope="col"
                                class="px-6 py-3 font-medium text-muted">

                                Unidade de saúde

                            </th>

                            <th scope="col"
                                class="px-6 py-3 font-medium text-muted">

                                Situação

                            </th>

                            <th scope="col"
                                class="px-6 py-3 text-right
                                       font-medium text-muted">

                                Ações

                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach ($users as $user)

                            @php

                                $initials = collect(
                                    preg_split('/\s+/', trim($user->name))
                                )
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($word) => mb_substr($word, 0, 1))
                                    ->implode('');

                            @endphp

                            <tr class="transition hover:bg-slate-50">


                                {{-- Identificação --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10
                                                    shrink-0 items-center
                                                    justify-center
                                                    rounded-full
                                                    bg-blue-100
                                                    text-sm font-semibold
                                                    text-blue-700">

                                            {{ mb_strtoupper($initials) }}

                                        </div>

                                        <div>

                                            <p class="font-medium
                                                      text-heading">

                                                {{ $user->name }}

                                            </p>

                                            <p class="mt-1 text-xs
                                                      text-muted">

                                                {{ $user->email }}

                                            </p>

                                            @if ($user->id === auth()->id())

                                                <span class="mt-1 inline-block
                                                             text-xs font-medium
                                                             text-blue-600">

                                                    Seu usuário

                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Perfil de acesso --}}

                                <td class="px-6 py-4">

                                    <x-user-role
                                        :role="$user->role"
                                    />

                                </td>


                                {{-- Unidade de saúde --}}

                                <td class="px-6 py-4 text-slate-600">

                                    {{ $user->healthUnit?->name ?? 'Não vinculada' }}

                                </td>


                                {{-- Situação --}}

                                <td class="px-6 py-4">

                                    <x-user-status
                                        :active="$user->is_active"
                                    />

                                </td>


                                {{-- Ações --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center
                                                justify-end gap-2">


                                        {{-- Editar usuário --}}

                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            title="Editar usuário"
                                            aria-label="Editar {{ $user->name }}"
                                            class="inline-flex items-center
                                                justify-center rounded-lg
                                                border border-blue-300
                                                bg-blue-50 p-2
                                                text-blue-600 transition
                                                hover:bg-blue-100
                                                hover:border-blue-400"
                                        >

                                            <x-icon
                                                name="edit"
                                                class="h-4 w-4"
                                            />

                                        </a>


                                        {{-- Redefinir senha --}}

                                        <a
                                            href="{{ route('users.password.edit', $user) }}"
                                            title="Redefinir senha"
                                            aria-label="Redefinir senha de {{ $user->name }}"
                                            class="inline-flex items-center
                                                justify-center rounded-lg
                                                border border-slate-300
                                                bg-slate-50 p-2
                                                text-slate-600 transition
                                                hover:border-slate-400
                                                hover:bg-slate-100"
                                        >

                                            <x-icon
                                                name="lock"
                                                class="h-4 w-4"
                                            />

                                        </a>


                                        {{-- Ativar ou inativar --}}

                                        <x-user-status-action :user="$user" />

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Paginação --}}

            @if ($users->hasPages())

                <div class="border-t border-border px-6 py-4">

                    {{ $users->links() }}

                </div>

            @endif

        @else


            {{-- Estado vazio --}}

            <div class="flex flex-col items-center
                        justify-center px-6 py-14
                        text-center">

                <div class="flex h-14 w-14 items-center
                            justify-center rounded-full
                            bg-slate-100 text-slate-400">

                    <x-icon
                        name="users"
                        class="h-7 w-7"
                    />

                </div>

                <h3 class="mt-4 font-semibold text-heading">

                    Nenhum usuário cadastrado

                </h3>

                <p class="mt-2 max-w-sm text-sm text-muted">

                    Ainda não existem usuários cadastrados
                    no sistema.

                </p>

            </div>

        @endif

    </div>

</x-app-layout>