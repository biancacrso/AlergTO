<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthUnit extends Model
{
    protected $fillable = [
        'name',
        'type',
        'city',
    ];

    // Uma unidade pode possuir vários usuários.
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Uma unidade pode ser referência de vários pacientes.
    public function patients(): HasMany
    {
        return $this->hasMany(
            Patient::class,
            'reference_unit_id'
        );
    }
}