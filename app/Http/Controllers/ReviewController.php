<?php

namespace App\Http\Controllers;

use App\Interfaces\Repository\RecipeRepositoryInterface;
use App\Interfaces\Repository\ReviewRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur pour la gestion des avis
 */
class ReviewController extends Controller
{
    /**
     * Constructor
     */
    public function __construct(
        private ReviewRepositoryInterface $reviewRepository,
        private RecipeRepositoryInterface $recipeRepository
    ) {}

    /**
     * Afficher le formulaire d'avis pour une recette
     *
     * @param int $recipeId
     * @return View
     */
    public function create(int $recipeId): View
    {
        $recipe = $this->recipeRepository->findByIdWithIngredientsAndReviews($recipeId);

        if (!$recipe) {
            abort(404, 'Recette non trouvée');
        }

        return view('reviews.create', compact('recipe'));
    }

    /**
     * Enregistrer un nouvel avis
     *
     * @param Request $request
     * @param int $recipeId
     * @return RedirectResponse
     */
    public function store(Request $request, int $recipeId): RedirectResponse
    {
        // Validation des données
        $validatedData = $request->validate([
            'comment' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5'
        ], [
            'comment.required' => 'Le commentaire est obligatoire.',
            'comment.min' => 'Le commentaire doit contenir au moins 10 caractères.',
            'comment.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
            'rating.required' => 'La note est obligatoire.',
            'rating.min' => 'La note doit être au minimum de 1.',
            'rating.max' => 'La note doit être au maximum de 5.'
        ]);

        // Vérifier que la recette existe
        $recipe = $this->recipeRepository->findById($recipeId);
        if (!$recipe) {
            abort(404, 'Recette non trouvée');
        }

        // Créer l'avis
        $review = $this->reviewRepository->create([
            'recipe_id' => $recipeId,
            'comment' => $validatedData['comment'],
            'rating' => $validatedData['rating']
        ]);

        return redirect()
            ->route('reviews.success', ['review' => $review->id])
            ->with('success', 'Votre avis a été enregistré avec succès !');
    }

    /**
     * Afficher la page de confirmation après soumission d'avis
     *
     * @param int $reviewId
     * @return View
     */
    public function success(int $reviewId): View
    {
        $review = $this->reviewRepository->findById($reviewId);

        if (!$review) {
            abort(404, 'Avis non trouvé');
        }

        // Charger la recette associée
        $review->load('recipe');

        return view('reviews.success', compact('review'));
    }
}
