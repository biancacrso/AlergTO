<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'cns',
        'cpf',
        'birth_date',
        'reference_unit_id',
        'allergy_status',
        'allergy_status_updated_by',
        'allergy_status_updated_at',
        'created_by',
        'updated_by',
        'deletion_reason',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'allergy_status_updated_at' => 'datetime',
        ];
    }

    public function referenceUnit(): BelongsTo
    {
        return $this->belongsTo(
            HealthUnit::class,
            'reference_unit_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    public function allergyStatusUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'allergy_status_updated_by'
        );
    }

    public function allergyRecords(): HasMany
    {
        return $this->hasMany(AllergyRecord::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // Calcula o estado atual do histórico de alergias.
    public function allergyHistoryState(): string
    {
        if ($this->allergyRecords()->exists()) {
            return 'registered';
        }

        return $this->allergy_status;
    }
}