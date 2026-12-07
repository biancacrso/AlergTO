<?php

namespace App\Observers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditObserver
{
    /**
     * Registrar a criação de um registro.
     */
    public function created(Model $model): void
    {
        AuditService::record(
            'created',
            $model,
            null,
            $model->getAttributes()
        );
    }

    /**
     * Registrar a atualização de um registro.
     */
    public function updated(Model $model): void
    {
        $changes = Arr::except(
            $model->getChanges(),
            [
                'updated_at',
                'password',
                'remember_token',
            ]
        );

        $passwordChanged = $model instanceof User
            && $model->wasChanged('password');

        if (empty($changes) && ! $passwordChanged) {
            return;
        }

        $oldValues = Arr::only(
            $model->getRawOriginal(),
            array_keys($changes)
        );

        $action = 'updated';

        if (
            $model instanceof User
            && $model->wasChanged('is_active')
            && ! $model->is_active
        ) {
            $action = 'deactivated';
        }

        if ($passwordChanged) {
            $changes['password_changed'] = true;
        }

        AuditService::record(
            $action,
            $model,
            $oldValues,
            $changes
        );
    }

    /**
     * Registrar a inativação de um registro.
     */
    public function deleted(Model $model): void
    {
        AuditService::record(
            'deactivated',
            $model,
            null,
            [
                'deleted_at' => $model->deleted_at,
                'deletion_reason' => $model->deletion_reason,
            ]
        );
    }
}