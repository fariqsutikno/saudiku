<?php

namespace App\Models;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'service_category_id', 'title', 'slug', 'excerpt', 
    'description', 'price', 'is_starting_price', 
    'price_note', 'thumbnail', 'is_active', 
    'is_featured', 'sort_order'
])]

class Service extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_starting_price' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Accessor Format Harga (Contoh: Rp 50.000)
     */
    public function getFormattedPriceAttribute(): string
    {
        $formatted = 'Rp ' . number_format($this->price, 0, ',', '.');
        $prefix = $this->is_starting_price ? 'Mulai ' : '';
        $suffix = $this->price_note ? ' ' . $this->price_note : '';

        return $prefix . $formatted . $suffix;
    }

    public function getMetaTitleAttribute(): string
    {
        return "{$this->title} - Layanan Persiapan Beasiswa Saudi | Saudiku";
    }

    public function getMetaDescriptionAttribute(): string
    {
        $description = $this->excerpt ?? $this->description;
        
        if (!$description) {
            return "Layanan {$this->title} terbaik untuk persiapan pendaftaran beasiswa ke Arab Saudi. Proses mudah, cepat, dan terpercaya.";
        }

        return Str::limit(strip_tags($description), 160);
    }
}
