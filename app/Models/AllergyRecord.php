<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AllergyRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id',
        'substance_id',
        'reaction_type',
        'manifestations',
        'severity',
        'confirmation',
        'source',
        'notes',
        'created_by',
        'updated_by',
        'deletion_reason',
    ];

    // Paciente relacionado ao registro.
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Substância relacionada ao registro.
    public function substance(): BelongsTo
    {
        return $this->belongsTo(Substance::class);
    }

    // Profissional responsável pelo cadastro.
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Último profissional que alterou o registro.
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}