<?php

namespace App\Http\Controllers;

use App\Models\Substance;
use App\Http\Requests\StoreSubstanceRequest;
use App\Http\Requests\UpdateSubstanceRequest;
use App\Http\Requests\DeactivateSubstanceRequest;
use App\Http\Requests\SearchSubstanceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubstanceController extends Controller
{
    /**
     * Listar e pesquisar substâncias.
     */
    public function index(
        SearchSubstanceRequest $request
    ): View
    {
        $search = trim(
            $request->validated('search') ?? ''
        );

        $category = $request->validated('category');

        $substances = Substance::query()
            ->withCount('allergyRecords');

        if ($search !== '') {

            $substances->where(
                'name',
                'ilike',
                '%' . $search . '%'
            );
        }

        if ($category) {

            $substances->where(
                'category',
                $category
            );
        }

        $substances = $substances
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view(
            'substances.index',
            compact(
                'substances',
                'search',
                'category'
            )
        );
    }

    /**
     * Exibir o formulário de cadastro.
     */
    public function create(): View
    {
        return view('substances.create');
    }

    /**
     * Cadastrar uma nova substância.
     */
    public function store(
        StoreSubstanceRequest $request
    ): RedirectResponse
    {
        Substance::create(
            $request->validated()
        );

        return redirect()
            ->route('substances.index')
            ->with(
                'success',
                'Substância cadastrada com sucesso!'
            );
    }

    /**
     * Exibir o formulário de edição.
     */
    public function edit(
        Substance $substance
    ): View
    {
        return view(
            'substances.edit',
            compact('substance')
        );
    }

    /**
     * Atualizar uma substância.
     */
    public function update(
        UpdateSubstanceRequest $request,
        Substance $substance
    ): RedirectResponse
    {
        $substance->update(
            $request->validated()
        );

        return redirect()
            ->route('substances.index')
            ->with(
                'success',
                'Substância atualizada com sucesso!'
            );
    }

    /**
     * Inativar uma substância.
     */
    public function destroy(
        DeactivateSubstanceRequest $request,
        Substance $substance
    ): RedirectResponse
    {
        DB::transaction(function () use (
            $request,
            $substance
        ) {

            $substance->update([
                'deletion_reason' => $request->validated(
                    'deletion_reason'
                ),
            ]);

            $substance->delete();
        });

        return redirect()
            ->route('substances.index')
            ->with(
                'success',
                'Substância inativada com sucesso!'
            );
    }
}