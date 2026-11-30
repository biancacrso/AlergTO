<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Substance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'description',
        'deletion_reason',
    ];

    // Uma substância pode estar presente
    // em vários registros de alergia.
    public function allergyRecords(): HasMany
    {
        return $this->hasMany(AllergyRecord::class);
    }
}