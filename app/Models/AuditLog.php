<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    // A auditoria possui somente created_at.
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'patient_id',
        'old_values',
        'new_values',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // Usuário que realizou a ação.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Paciente relacionado à ação, quando aplicável.
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Registro que sofreu a alteração.
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }
}