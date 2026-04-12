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
use Illuminate\Support\Str;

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

    public function getDisplayStatusAttribute(): PostStatus
    {
        if ($this->status === PostStatus::PUBLISHED && $this->published_at?->isFuture()) {
            return PostStatus::SCHEDULED;
        }

        return $this->status;
    }

    public function getFavoriteCountFormattedAttribute(): string
    {
        $count = $this->favoritedBy()->count();
        
        if ($count >= 1000) {
            return round($count / 1000, 1) . 'k';
        }
        
        return (string) $count;
    }

    public function getMetaTitleAttribute(): string
    {
        return $this->attributes['meta_title'] ?? $this->title;
    }

    public function getMetaDescriptionAttribute(): string
    {
        return $this->attributes['meta_description'] ?? Str::limit(strip_tags($this->excerpt ?? $this->content), 160);
    }
    
    public function getOgImage(): string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : asset('images/default-og.jpg');
    }
}
