<?php

namespace App\Models;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

#[Fillable(['name', 'slug', 'sort_order', 'is_active'])]

class FaqCategory extends Model implements Sortable
{
    use HasFactory, SortableTrait;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public $sortable = [
        'order_column_name' => 'sort_order',
        'sort_when_creating' => true,
    ];

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }
}
