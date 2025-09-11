<?php

namespace App\Interfaces\Repository;

use App\Models\Ingredient;

/**
 * Interface pour les implémentations de repository d'ingrédients
 * Contient uniquement ce qui est necessaire pour l'import
 */
interface IngredientRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Trouver ou créer un ingrédient par nom
     * 
     * @param string $name
     * @return Ingredient
     */
    public function findOrCreateByName(string $name): Ingredient;
}