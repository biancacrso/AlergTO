<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\Patient;
use App\Http\Requests\SearchAuditLogRequest;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Listar e filtrar registros de auditoria.
     */
    public function index(
        SearchAuditLogRequest $request
    ): View
    {
        $filters = $request->validated();

        $query = AuditLog::query()
            ->with([
                'user',

                'patient' => function ($query) {
                    $query->withTrashed();
                },
            ]);

        if (! empty($filters['user_id'])) {

            $query->where(
                'user_id',
                $filters['user_id']
            );
        }

        if (! empty($filters['patient_id'])) {

            $query->where(
                'patient_id',
                $filters['patient_id']
            );
        }

        if (! empty($filters['action'])) {

            $query->where(
                'action',
                $filters['action']
            );
        }

        if (! empty($filters['start_date'])) {

            $query->whereDate(
                'created_at',
                '>=',
                $filters['start_date']
            );
        }

        if (! empty($filters['end_date'])) {

            $query->whereDate(
                'created_at',
                '<=',
                $filters['end_date']
            );
        }

        $auditLogs = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $users = User::orderBy('name')
            ->get(['id', 'name']);

        $selectedPatient = ! empty($filters['patient_id'])
            ? Patient::withTrashed()
                ->select('id', 'name')
                ->find($filters['patient_id'])
            : null;

        return view(
            'audit-logs.index',
            compact(
                'auditLogs',
                'users',
                'selectedPatient',
                'filters'
            )
        );
    }

    /**
     * Exibir os detalhes de um registro.
     */
    public function show(AuditLog $auditLog): View
    {
        $auditLog->load([
            'user',

            'patient' => function ($query) {
                $query->withTrashed();
            },
        ]);

        return view(
            'audit-logs.show',
            compact('auditLog')
        );
    }
}