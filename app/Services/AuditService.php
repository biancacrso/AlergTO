<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\AllergyRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;

class AuditService
{
    public static function record(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void
    {
        $userId = Auth::id();

        if (! $userId) {
            return;
        }

        $patientId = match (true) {
            $model instanceof Patient => $model->id,
            $model instanceof AllergyRecord => $model->patient_id,
            default => null,
        };

        $protectedFields = [
            'password',
            'remember_token',
            'password_confirmation',
        ];

        $oldValues = $oldValues === null
            ? null
            : Arr::except($oldValues, $protectedFields);

        $newValues = $newValues === null
            ? null
            : Arr::except($newValues, $protectedFields);

        AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
            'patient_id' => $patientId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => app()->runningInConsole()
                ? null
                : request()->ip(),
        ]);
    }
}