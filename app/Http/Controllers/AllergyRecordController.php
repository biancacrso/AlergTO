<?php

namespace App\Http\Controllers;

use App\Services\AuditService;
use App\Models\Patient;
use App\Models\Substance;
use App\Models\AllergyRecord;
use App\Http\Requests\StoreAllergyRecordRequest;
use App\Http\Requests\UpdateAllergyRecordRequest;
use App\Http\Requests\DeactivateAllergyRecordRequest;
use App\Http\Requests\UpdateAllergyStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AllergyRecordController extends Controller
{
    /**
     * Exibir o formulário de cadastro.
     */
    public function create(Patient $patient): View
    {
        $substances = Substance::orderBy('name')->get();

        return view(
            'allergy-records.create',
            compact('patient', 'substances')
        );
    }

    /**
     * Cadastrar um registro de alergia.
     */
    public function store(
        StoreAllergyRecordRequest $request,
        Patient $patient
    ): RedirectResponse
    {
        DB::transaction(function () use ($request, $patient) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->id);

            $data = $request->validated();

            $substance = Substance::query()
                ->lockForUpdate()
                ->find($data['substance_id']);

            if (! $substance) {
                throw ValidationException::withMessages([
                    'substance_id' => 'A substância não está disponível.',
                ]);
            }

            $alreadyExists = $patient->allergyRecords()
                ->where('substance_id', $substance->id)
                ->exists();

            if ($alreadyExists) {
                throw ValidationException::withMessages([
                    'substance_id' => 'Já existe um registro ativo desta substância para o paciente.',
                ]);
            }

            $data['created_by'] = Auth::id();
            $data['updated_by'] = Auth::id();

            $patient->allergyRecords()->create($data);

            if ($patient->allergy_status === 'no_known_allergies') {

                $patient->update([
                    'allergy_status' => 'not_investigated',
                    'allergy_status_updated_by' => Auth::id(),
                    'allergy_status_updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Registro de alergia cadastrado com sucesso!');
    }

    /**
     * Exibir o formulário de edição.
     */
    public function edit(
        Patient $patient,
        AllergyRecord $allergyRecord
    ): View
    {
        abort_unless(
            $allergyRecord->patient_id === $patient->id,
            404
        );

        $allergyRecord->load([
            'substance' => function ($query) {
                $query->withTrashed();
            },
        ]);

        AuditService::record('viewed', $allergyRecord);

        return view(
            'allergy-records.edit',
            compact('patient', 'allergyRecord')
        );
    }

    /**
     * Atualizar um registro de alergia.
     */
    public function update(
        UpdateAllergyRecordRequest $request,
        Patient $patient,
        AllergyRecord $allergyRecord
    ): RedirectResponse
    {
        DB::transaction(function () use (
            $request,
            $patient,
            $allergyRecord
        ) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->id);

            $record = $patient->allergyRecords()
                ->lockForUpdate()
                ->findOrFail($allergyRecord->id);

            $data = $request->validated();

            $data['updated_by'] = Auth::id();

            $record->update($data);
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Registro de alergia atualizado com sucesso!');
    }

    /**
     * Inativar um registro de alergia.
     */
    public function destroy(
        DeactivateAllergyRecordRequest $request,
        Patient $patient,
        AllergyRecord $allergyRecord
    ): RedirectResponse
    {
        DB::transaction(function () use (
            $request,
            $patient,
            $allergyRecord
        ) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->id);

            $record = $patient->allergyRecords()
                ->lockForUpdate()
                ->findOrFail($allergyRecord->id);

            $record->update([
                'deletion_reason' => $request->validated(
                    'deletion_reason'
                ),
                'updated_by' => Auth::id(),
            ]);

            $record->delete();

            if (! $patient->allergyRecords()->exists()) {

                $patient->update([
                    'allergy_status' => 'not_investigated',
                    'allergy_status_updated_by' => Auth::id(),
                    'allergy_status_updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Registro de alergia inativado com sucesso!');
    }

    /**
     * Atualizar o estado do histórico de alergias.
     */
    public function updateStatus(
        UpdateAllergyStatusRequest $request,
        Patient $patient
    ): RedirectResponse
    {
        DB::transaction(function () use ($request, $patient) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->id);

            if ($patient->allergyRecords()->exists()) {

                throw ValidationException::withMessages([
                    'allergy_status' => 'O paciente possui registros ativos de alergias. Não é possível alterar manualmente o estado do histórico.',
                ]);
            }

            $patient->update([
                'allergy_status' => $request->validated(
                    'allergy_status'
                ),
                'allergy_status_updated_by' => Auth::id(),
                'allergy_status_updated_at' => now(),
                'updated_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Estado do histórico atualizado com sucesso!');
    }
}