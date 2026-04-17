<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image'];

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class);
    }

    public static function findByIngredients(array $ids)
    {
        return self::whereHas('ingredients', fn($q) => $q->whereIn('ingredients.id', $ids))
            ->withCount(['ingredients' => fn($q) => $q->whereIn('ingredients.id', $ids)])
            ->orderByDesc('ingredients_count')
            ->get();
    }
}