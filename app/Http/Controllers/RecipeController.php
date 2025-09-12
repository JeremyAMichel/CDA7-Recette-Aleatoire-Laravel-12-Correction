<?php

namespace App\Http\Controllers;

use App\Interfaces\Repository\RecipeRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur pour la gestion des recettes
 */
class RecipeController extends Controller
{
    /**
     * Constructor
     */
    public function __construct(
        private RecipeRepositoryInterface $recipeRepository
    ) {}

    /**
     * Afficher une recette aléatoire
     * Page principale de l'application
     *
     * @return View
     */
    public function index(): View
    {
        $recipe = $this->recipeRepository->getRandomRecipeWithIngredients();

        return view('recipes.show', compact('recipe'));
    }

    /**
     * Afficher une recette spécifique par ID avec ses avis
     *
     * @param int $id
     * @return View
     */
    public function show(int $id): View
    {
        $recipe = $this->recipeRepository->findByIdWithIngredientsAndReviews($id);

        if (!$recipe) {
            abort(404, 'Recette non trouvée');
        }

        return view('recipes.show', compact('recipe'));
    }
}
