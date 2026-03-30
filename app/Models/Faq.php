<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('faq_category_id', 'question', 'answer', 'is_active')]

class Faq extends Model
{
    use HasFactory;

    protected function casts(): array {
        return [
            'is_active' => 'boolean',
        ];
    }
}
