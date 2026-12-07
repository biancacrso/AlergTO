<x-app-layout>

    <x-page-header
        title="Bem-vindo ao AlergTO"
        description="Sistema de Registro de Alergias."
    />

    <div class="app-card">

        <div class="card-body">

            <div class="mb-5 flex h-14 w-14
                        items-center justify-center
                        rounded-xl bg-primary-50
                        text-primary">

                <x-icon name="check" class="h-8 w-8" />

            </div>

            <h2 class="text-xl font-semibold text-heading">

                Estrutura visual configurada

            </h2>

            <p class="mt-2 text-sm leading-relaxed
                      text-muted">

                O ambiente do AlergTO está sendo preparado
                para a consulta e o gerenciamento dos
                registros de alergias dos pacientes.

            </p>

            <div class="mt-6 border-t border-border pt-6">

                <h3 class="mb-4 text-sm font-semibold">

                    Indicadores do histórico de alergias

                </h3>

                <div class="flex flex-wrap gap-3">

                    <x-allergy-status status="registered" />

                    <x-allergy-status status="no_known_allergies" />

                    <x-allergy-status status="unknown" />

                    <x-allergy-status status="not_investigated" />

                </div>

            </div>

        </div>

    </div>

</x-app-layout>