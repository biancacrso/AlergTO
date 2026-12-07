<?php

namespace App\Http\Controllers;

use App\Services\AuditService;
use App\Models\Patient;
use App\Models\HealthUnit;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Requests\DeactivatePatientRequest;
use App\Http\Requests\SearchPatientRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PatientController extends Controller
{
    /**
     * Listar e pesquisar pacientes.
     */
    public function index(SearchPatientRequest $request): View
    {
        $search = trim($request->validated('search') ?? '');

        $patients = Patient::query()
            ->with('referenceUnit')
            ->withCount('allergyRecords');

        if ($search !== '') {

            $patients->where(function ($query) use ($search) {

                $query->where('name', 'ilike', '%' . $search . '%')
                    ->orWhere('cns', $search)
                    ->orWhere('cpf', $search);

            });

        } else {

            $patients->whereRaw('1 = 0');

        }

        $patients = $patients
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact(
            'patients',
            'search'
        ));
    }

    /**
     * Exibir o formulário de cadastro.
     */
    public function create(): View
    {
        $healthUnits = HealthUnit::orderBy('name')->get();

        return view(
            'patients.create',
            compact('healthUnits')
        );
    }

    /**
     * Cadastrar um paciente.
     */
    public function store(
        StorePatientRequest $request
    ): RedirectResponse
    {
        $data = $request->validated();

        $possibleDuplicate = Patient::query()
            ->whereRaw('LOWER(name) = LOWER(?)', [
                $data['name'],
            ])
            ->whereDate('birth_date', $data['birth_date'])
            ->exists();

        if (
            $possibleDuplicate
            && ! $request->boolean('confirm_duplicate')
        ) {
            return back()
                ->withInput()
                ->with('possible_duplicate', true)
                ->withErrors([
                    'name' => 'Já existe um paciente com o mesmo nome e data de nascimento. Confira os dados antes de confirmar.',
                ]);
        }

        $data = Arr::except($data, [
            'confirm_duplicate',
        ]);

        $data['allergy_status'] = 'not_investigated';
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $patient = Patient::create($data);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Paciente cadastrado com sucesso!');
    }

    /**
     * Exibir o perfil do paciente.
     */
    public function show(Patient $patient): View
    {
        $patient->load([
            'referenceUnit',
            'createdBy',
            'updatedBy',
            'allergyStatusUpdatedBy',

            'allergyRecords' => function ($query) {

                $query->with([
                    'substance' => function ($substance) {
                        $substance->withTrashed();
                    },

                    'createdBy',
                    'updatedBy',
                ])
                ->orderByRaw("
                    CASE severity
                        WHEN 'severe' THEN 1
                        WHEN 'moderate' THEN 2
                        WHEN 'mild' THEN 3
                        ELSE 4
                    END
                ")
                ->orderByRaw("
                    CASE confirmation
                        WHEN 'confirmed' THEN 1
                        WHEN 'suspected' THEN 2
                        ELSE 3
                    END
                ")
                ->latest('created_at');
            },
        ]);

        AuditService::record('viewed', $patient);

        return view(
            'patients.show',
            compact('patient')
        );
    }

    /**
     * Exibir o formulário de edição.
     */
    public function edit(Patient $patient): View
    {
        $healthUnits = HealthUnit::orderBy('name')->get();

        AuditService::record('viewed', $patient);

        return view(
            'patients.edit',
            compact('patient', 'healthUnits')
        );
    }

    /**
     * Atualizar os dados cadastrais.
     */
    public function update(
        UpdatePatientRequest $request,
        Patient $patient
    ): RedirectResponse
    {
        $data = $request->validated();

        $possibleDuplicate = Patient::query()
            ->where('id', '!=', $patient->id)
            ->whereRaw('LOWER(name) = LOWER(?)', [
                $data['name'],
            ])
            ->whereDate('birth_date', $data['birth_date'])
            ->exists();

        if (
            $possibleDuplicate
            && ! $request->boolean('confirm_duplicate')
        ) {
            return back()
                ->withInput()
                ->with('possible_duplicate', true)
                ->withErrors([
                    'name' => 'Existe outro paciente com o mesmo nome e data de nascimento. Confira os dados.',
                ]);
        }

        $data = Arr::except($data, [
            'confirm_duplicate',
        ]);

        $data['updated_by'] = Auth::id();

        $patient->update($data);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Paciente atualizado com sucesso!');
    }

    /**
     * Inativar um paciente.
     */
    public function destroy(
        DeactivatePatientRequest $request,
        Patient $patient
    ): RedirectResponse
    {
        DB::transaction(function () use ($request, $patient) {

            $patient->update([
                'deletion_reason' => $request->validated(
                    'deletion_reason'
                ),
                'updated_by' => Auth::id(),
            ]);

            $patient->delete();
        });

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente inativado com sucesso!');
    }
}