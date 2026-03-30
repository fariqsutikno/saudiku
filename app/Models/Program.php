<?php

namespace App\Models;

use App\Enums\DegreeLevel;
use App\Enums\Language;
use App\Enums\TargetGender;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'faculty_id', 'name', 'description', 'has_language_prep', 
    'degree_level', 'target_gender', 'language'
])]

class Program extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'has_language_prep' => 'boolean',
            'degree_level' => DegreeLevel::class,
            'target_gender' => TargetGender::class,
            'language' => Language::class,
        ];
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }
}
