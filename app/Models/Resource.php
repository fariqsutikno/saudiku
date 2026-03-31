<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'resource_category_id', 'scholarship_id', 'title', 'slug', 
    'file_path', 'file_size', 'file_extension', 'description', 
    'download_count', 'is_active', 'is_featured'
])]

class Resource extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'download_count' => 'integer',
        ];
    }
}
