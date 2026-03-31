<?php

namespace App\Models;

use App\Models\University;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'university_id', 'photo_path', 'alt_text', 'slug', 
    'caption', 'is_main', 'sort_order'
])]

class UniversityGallery extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_main' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
}
