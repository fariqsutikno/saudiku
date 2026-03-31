<?php

namespace App\Models;

use App\Models\University;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'icon'])]

class UniversityFacility extends Model
{
    use HasFactory;

    public function universities(): BelongsToMany
    {
        return $this->belongsToMany(University::class, 'facility_university')
                    ->withPivot('description')
                    ->withTimestamps();
    }
}
