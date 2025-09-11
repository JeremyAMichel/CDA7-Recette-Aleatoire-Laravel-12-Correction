<?php

namespace App\Repositories;

use App\Interfaces\Repository\IngredientRepositoryInterface;
use App\Models\Ingredient;

class IngredientRepository extends BaseRepository implements IngredientRepositoryInterface
{
    public function __construct(Ingredient $ingredient)
    {
        parent::__construct($ingredient);
    }

    public function findOrCreateByName(string $name): Ingredient
    {
        return $this->model->firstOrCreate(['name' => trim($name)]);
    }
}