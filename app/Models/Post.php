<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Models\User;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_favorites')->withTimestamps();
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->isScheduled()) {
            return 'Scheduled';
        }

        return ucfirst($this->status);
    }

    private function isScheduled(): bool
    {
        return $this->status === 'published'
            && $this->published_at?->isFuture();
    }
}
