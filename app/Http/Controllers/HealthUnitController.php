<?php

namespace App\Http\Controllers;

use App\Models\HealthUnit;
use App\Http\Requests\StoreHealthUnitRequest;
use App\Http\Requests\UpdateHealthUnitRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class HealthUnitController extends Controller
{
    /**
     * Listar as unidades de saúde.
     */
    public function index(): View
    {
        $healthUnits = HealthUnit::orderBy('name')
            ->paginate(10);

        return view('health-units.index', compact('healthUnits'));
    }

    /**
     * Exibir o formulário de cadastro.
     */
    public function create(): View
    {
        return view('health-units.create');
    }

    /**
     * Salvar uma nova unidade de saúde.
     */
    public function store(
        StoreHealthUnitRequest $request
    ): RedirectResponse
    {
        HealthUnit::create($request->validated());

        return redirect()
            ->route('health-units.index')
            ->with('success', 'Unidade de saúde cadastrada com sucesso!');
    }

    /**
     * Exibir o formulário de edição.
     */
    public function edit(HealthUnit $healthUnit): View
    {
        return view('health-units.edit', compact('healthUnit'));
    }

    /**
     * Atualizar uma unidade de saúde.
     */
    public function update(
        UpdateHealthUnitRequest $request,
        HealthUnit $healthUnit
    ): RedirectResponse
    {
        $healthUnit->update($request->validated());

        return redirect()
            ->route('health-units.index')
            ->with('success', 'Unidade de saúde atualizada com sucesso!');
    }
}