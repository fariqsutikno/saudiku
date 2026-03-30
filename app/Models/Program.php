<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        ];
    }
}
