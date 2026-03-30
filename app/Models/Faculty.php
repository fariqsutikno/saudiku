<?php

namespace App\Models;

use App\Models\University;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['university_id', 'name', 'description'])]

class Faculty extends Model
{
    use HasFactory;

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
}
