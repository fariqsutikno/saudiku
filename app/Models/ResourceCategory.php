<?php

namespace App\Models;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description'])]

class ResourceCategory extends Model
{
    use HasFactory;

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class, 'resource_category_id');
    }
}
