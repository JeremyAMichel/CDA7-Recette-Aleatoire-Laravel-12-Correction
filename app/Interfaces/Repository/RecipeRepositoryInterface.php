<?php

namespace App\Interfaces\Repository;

use App\Models\Recipe;

interface RecipeRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Obtenir une recette aléatoire avec ses ingrédients
     * 
     * @return Recipe|null
     */
    public function getRandomRecipeWithIngredients(): ?Recipe;

    /**
     * Trouver une recette par son nom
     *
     * @param string $name
     * @return Recipe|null
     */
    public function findByName(string $name): ?Recipe;

    /**
     * Trouver une recette par ID avec ses ingrédients et avis
     *
     * @param int $id
     * @return Recipe|null
     */
    public function findByIdWithIngredientsAndReviews(int $id): ?Recipe;
}
