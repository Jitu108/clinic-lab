<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Diagnosis extends Model
{
    use HasFactory;

    protected $fillable = ['icd10_code', 'description'];

    public function encounters(): BelongsToMany
    {
        return $this->belongsToMany(Encounter::class, 'encounter_diagnoses')
            ->using(EncounterDiagnosis::class);
    }
}
