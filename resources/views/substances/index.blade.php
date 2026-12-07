<x-app-layout>

    @php

        $categories = [
            'medication' => 'Medicamento',
            'food' => 'Alimento',
            'environmental' => 'Ambiental',
            'latex' => 'Látex',
            'other' => 'Outra',
        ];

    @endphp


    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Substâncias"
        description="Gerencie o catálogo de substâncias relacionadas às alergias."
    >

        <x-slot name="actions">

            <a
                href="{{ route('substances.create') }}"
                class="btn-primary"
            >

                <x-icon name="plus" />

                Nova substância

            </a>

        </x-slot>

    </x-page-header>


    <div class="space-y-6">


        {{-- Pesquisa e filtros --}}

        <div class="app-card">

            <div class="card-header">

                <div>

                    <h2 class="font-semibold text-heading">

                        Pesquisar substâncias

                    </h2>

                    <p class="mt-1 text-sm text-muted">

                        Localize substâncias pelo nome ou categoria.

                    </p>

                </div>

            </div>


            <div class="card-body">

                <form
                    method="GET"
                    action="{{ route('substances.index') }}"
                >

                    <div class="grid grid-cols-1 gap-4
                                lg:grid-cols-12 lg:items-end">


                        {{-- Nome da substância --}}

                        <div class="lg:col-span-5">

                            <x-input-label
                                for="search"
                                value="Nome da substância"
                            />

                            <x-text-input
                                id="search"
                                name="search"
                                type="text"
                                class="block w-full"
                                :value="$search ?? ''"
                                maxlength="150"
                                placeholder="Digite o nome da substância..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                            />

                        </div>


                        {{-- Categoria --}}

                        <div class="lg:col-span-4">

                            <x-input-label
                                for="category"
                                value="Categoria"
                            />

                            <select
                                id="category"
                                name="category"
                                class="block w-full rounded-lg
                                       border-slate-300 text-sm
                                       shadow-sm
                                       focus:border-primary-500
                                       focus:ring-primary-500"
                            >

                                <option value="">

                                    Todas as categorias

                                </option>

                                @foreach ($categories as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(
                                            ($category ?? '') === $value
                                        )
                                    >

                                        {{ $label }}

                                    </option>

                                @endforeach

                            </select>

                            <x-input-error
                                :messages="$errors->get('category')"
                            />

                        </div>


                        {{-- Ações da pesquisa --}}

                        <div class="flex flex-wrap gap-2
                                    lg:col-span-3">

                            <x-primary-button type="submit">

                                <x-icon name="search" />

                                Pesquisar

                            </x-primary-button>

                            <a
                                href="{{ route('substances.index') }}"
                                class="btn-secondary"
                            >

                                Limpar

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Listagem de substâncias --}}

        <div class="app-card overflow-hidden">

            <div class="card-header">

                <div>

                    <h2 class="font-semibold text-heading">

                        Substâncias cadastradas

                    </h2>

                    <p class="mt-1 text-sm text-muted">

                        {{ $substances->total() }}
                        substância(s) encontrada(s).

                    </p>

                </div>

            </div>


            @if ($substances->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-border
                                      bg-slate-50">

                            <tr>

                                <th scope="col"
                                    class="px-6 py-3
                                           font-medium text-muted">

                                    Nome

                                </th>

                                <th scope="col"
                                    class="px-6 py-3
                                           font-medium text-muted">

                                    Categoria

                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-center
                                           font-medium text-muted">

                                    Registros ativos

                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-right
                                           font-medium text-muted">

                                    Ações

                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @foreach ($substances as $substance)

                                <tr class="transition hover:bg-slate-50">


                                    {{-- Nome e descrição --}}

                                    <td class="px-6 py-4">

                                        <p class="font-medium text-heading">

                                            {{ $substance->name }}

                                        </p>

                                        @if ($substance->description)

                                            <p class="mt-1 max-w-xs
                                                      break-words
                                                      text-xs text-muted">

                                                {{ \Illuminate\Support\Str::limit(
                                                    $substance->description,
                                                    80
                                                ) }}

                                            </p>

                                        @endif

                                    </td>


                                    {{-- Categoria --}}

                                    <td class="px-6 py-4">

                                        <x-substance-category
                                            :category="$substance->category"
                                        />

                                    </td>


                                    {{-- Quantidade de registros --}}

                                    <td class="px-6 py-4 text-center">

                                        <span class="font-medium
                                                     text-heading">

                                            {{ $substance->allergy_records_count }}

                                        </span>

                                    </td>


                                    {{-- Ações --}}

                                    <td class="px-6 py-4">

                                        <div class="flex items-center
                                                    justify-end gap-2">


                                            {{-- Editar --}}

                                            <a
                                                href="{{ route('substances.edit', $substance) }}"
                                                title="Editar substância"
                                                aria-label="Editar {{ $substance->name }}"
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

                                            {{-- Inativar --}}

                                            <x-deactivate-substance-modal :substance="$substance" />

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Paginação --}}

                @if ($substances->hasPages())

                    <div class="border-t border-border px-6 py-4">

                        {{ $substances->links() }}

                    </div>

                @endif


            @else


                {{-- Estado vazio --}}

                <div class="flex flex-col items-center
                            justify-center px-6 py-14 text-center">

                    <div class="flex h-14 w-14 items-center
                                justify-center rounded-full
                                bg-slate-100 text-slate-400">

                        <x-icon name="search" class="h-7 w-7" />

                    </div>

                    <h3 class="mt-4 font-semibold text-heading">

                        Nenhuma substância encontrada

                    </h3>

                    <p class="mt-2 max-w-sm text-sm text-muted">

                        Não encontramos substâncias correspondentes
                        aos filtros informados.

                    </p>

                    <a
                        href="{{ route('substances.index') }}"
                        class="btn-secondary mt-5"
                    >

                        Limpar filtros

                    </a>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>