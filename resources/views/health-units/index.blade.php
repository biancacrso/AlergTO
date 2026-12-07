<x-app-layout>

    {{-- Cabeçalho da página --}}

    <x-page-header
        title="Unidades de saúde"
        description="Gerencie as unidades de saúde vinculadas ao AlergTO."
    >

        <x-slot name="actions">

            <a
                href="{{ route('health-units.create') }}"
                class="btn-primary"
            >

                <x-icon name="plus" />

                Nova unidade

            </a>

        </x-slot>

    </x-page-header>


    {{-- Listagem de unidades --}}

    <div class="app-card overflow-hidden">

        <div class="card-header">

            <div>

                <h2 class="font-semibold text-heading">

                    Unidades cadastradas

                </h2>

                <p class="mt-1 text-sm text-muted">

                    {{ $healthUnits->total() }}
                    unidade(s) de saúde cadastrada(s).

                </p>

            </div>

        </div>


        @if ($healthUnits->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-border
                                  bg-slate-50">

                        <tr>

                            <th
                                scope="col"
                                class="px-6 py-3 font-medium
                                       text-muted"
                            >

                                Unidade de saúde

                            </th>

                            <th
                                scope="col"
                                class="px-6 py-3 font-medium
                                       text-muted"
                            >

                                Tipo

                            </th>

                            <th
                                scope="col"
                                class="px-6 py-3 font-medium
                                       text-muted"
                            >

                                Município

                            </th>

                            <th
                                scope="col"
                                class="px-6 py-3 text-right
                                       font-medium text-muted"
                            >

                                Ações

                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach ($healthUnits as $healthUnit)

                            <tr class="transition hover:bg-slate-50">


                                {{-- Nome da unidade --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10
                                                    shrink-0 items-center
                                                    justify-center
                                                    rounded-lg
                                                    bg-blue-50
                                                    text-blue-600">

                                            <x-icon name="plus" />

                                        </div>

                                        <p class="font-medium
                                                  text-heading">

                                            {{ $healthUnit->name }}

                                        </p>

                                    </div>

                                </td>


                                {{-- Tipo da unidade --}}

                                <td class="px-6 py-4">

                                    <x-health-unit-type
                                        :type="$healthUnit->type"
                                    />

                                </td>


                                {{-- Município --}}

                                <td class="px-6 py-4 text-slate-600">

                                    {{ $healthUnit->city }}

                                </td>


                                {{-- Ações --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center
                                                justify-end gap-2">

                                        <a
                                            href="{{ route('health-units.edit', $healthUnit) }}"
                                            title="Editar unidade de saúde"
                                            aria-label="Editar {{ $healthUnit->name }}"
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

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Paginação --}}

            @if ($healthUnits->hasPages())

                <div class="border-t border-border px-6 py-4">

                    {{ $healthUnits->links() }}

                </div>

            @endif


        @else


            {{-- Estado vazio --}}

            <div class="flex flex-col items-center
                        justify-center px-6 py-14 text-center">

                <div class="flex h-14 w-14 items-center
                            justify-center rounded-full
                            bg-slate-100 text-slate-400">

                    <x-icon
                        name="plus"
                        class="h-7 w-7"
                    />

                </div>

                <h3 class="mt-4 font-semibold text-heading">

                    Nenhuma unidade cadastrada

                </h3>

                <p class="mt-2 max-w-sm text-sm text-muted">

                    Ainda não existem unidades de saúde
                    cadastradas no sistema.

                </p>

            </div>

        @endif

    </div>

</x-app-layout>