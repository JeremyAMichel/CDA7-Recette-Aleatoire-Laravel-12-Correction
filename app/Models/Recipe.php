<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'name',
        'preparation_time',
        'cooking_time',
        'serves'
    ];

    protected $casts = [
        'serves' => 'integer'
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients');
    }
}
