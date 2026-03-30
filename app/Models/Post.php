<?php

namespace App\Models;

use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'author_id', 'post_category_id', 'title', 'slug', 'thumbnail', 
    'excerpt', 'content', 'status', 'is_featured', 
    'view_count', 'meta_title', 'meta_description', 'published_at'
])]

class Post extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'view_count' => 'integer',
            'published_at' => 'datetime',
            'status' => PostStatus::class,
        ];
    }
}
