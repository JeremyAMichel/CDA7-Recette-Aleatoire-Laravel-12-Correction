<?php

namespace App\Repositories;

use App\Interfaces\Repository\RecipeRepositoryInterface;
use App\Models\Recipe;

class RecipeRepository extends BaseRepository implements RecipeRepositoryInterface
{
    public function __construct(Recipe $recipe)
    {
        parent::__construct($recipe);
    }

    public function getRandomRecipeWithIngredients(): ?Recipe
    {
        return $this->model->with('ingredients')->inRandomOrder()->first();
    }

    public function findByName(string $name): ?Recipe
    {
        return $this->model->where('name', $name)->first();
    }

    public function findByIdWithIngredientsAndReviews(int $id): ?Recipe
    {
        return $this->model->with(['ingredients', 'reviews' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->find($id);
    }
}
