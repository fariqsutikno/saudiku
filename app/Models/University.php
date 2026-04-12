<?php

namespace App\Models;

use App\Enums\UniversityCategory;
use App\Models\Faculty;
use App\Models\Scholarship;
use App\Models\UniversityFacility;
use App\Models\UniversityGallery;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'city', 'link_map', 'logo', 'description', 
    'website_url', 'instagram_url', 'twitter_url', 'ppmi_instagram_url',
    'is_active', 'is_featured', 'global_rank', 'country_rank', 
    'rank_source', 'category', 'requires_mahram', 'has_language_program',
    'meta_title', 'meta_description'
])]

class University extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'requires_mahram' => 'boolean',
            'has_language_program' => 'boolean',
            'global_rank' => 'integer',
            'country_rank' => 'integer',
            'category' => UniversityCategory::class,
        ];
    }

    public function faculties(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }

    public function scholarships(): BelongsToMany
    {
        return $this->belongsToMany(Scholarship::class)->withTimestamps();
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'university_favorites')->withTimestamps();
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(UniversityFacility::class, 'facility_university')
                    ->withPivot('description')
                    ->withTimestamps();
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(UniversityGallery::class)->orderBy('sort_order');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(UniversityGallery::class)->where('is_main', true);
    }

    public function getFavoriteCountFormattedAttribute(): string
    {
        $count = $this->favoritedBy()->count();
        
        if ($count >= 1000) {
            return round($count / 1000, 1) . 'k';
        }
        
        return (string) $count;
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo 
            ? asset('storage/' . $this->logo) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }

    public function getMetaTitleAttribute(): string
    {
        $title = $this->attributes['meta_title'] ?? "Beasiswa {$this->name} " . date('Y');
        
        return $title . ' | Saudiku';
    }

    public function getMetaDescriptionAttribute(): string
    {
        $description = $this->attributes['meta_description'] 
                ?? $this->description 
                ?? "Temukan informasi lengkap mengenai pendaftaran beasiswa, fakultas, dan fasilitas di {$this->name} melalui portal Saudiku.";
        
        return Str::limit(strip_tags($description), 160);
    }

    public function getOgImageAttribute(): string
    {
        return $this->logo 
            ? asset('storage/' . $this->logo) 
            : asset('images/default-og.jpg');
    }
}
