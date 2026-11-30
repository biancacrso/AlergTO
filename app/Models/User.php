<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'health_unit_id',
        'professional_registry',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Unidade à qual o usuário pertence.
    public function healthUnit(): BelongsTo
    {
        return $this->belongsTo(HealthUnit::class);
    }

    // Pacientes cadastrados pelo profissional.
    public function createdPatients(): HasMany
    {
        return $this->hasMany(Patient::class, 'created_by');
    }

    // Pacientes atualizados pelo profissional.
    public function updatedPatients(): HasMany
    {
        return $this->hasMany(Patient::class, 'updated_by');
    }

    // Registros de alergia criados.
    public function createdAllergyRecords(): HasMany
    {
        return $this->hasMany(
            AllergyRecord::class,
            'created_by'
        );
    }

    // Registros de alergia atualizados.
    public function updatedAllergyRecords(): HasMany
    {
        return $this->hasMany(
            AllergyRecord::class,
            'updated_by'
        );
    }

    // Registros de auditoria.
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // Verifica se o usuário está ativo.
    public function isActive(): bool
    {
        return $this->is_active;
    }

    // Verifica se o usuário é administrador.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}