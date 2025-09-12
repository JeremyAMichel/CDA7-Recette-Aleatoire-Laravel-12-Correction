<?php

use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/**
 * Route principale - Afficher une recette aléatoire
 */
Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');

/**
 * Route pour afficher une recette spécifique
 */
Route::get('/recipe/{id}', [RecipeController::class, 'show'])->name('recipes.show');

/**
 * Routes pour les avis
 */
Route::prefix('recipe/{recipeId}/review')->group(function () {
    // Formulaire d'avis
    Route::get('/create', [ReviewController::class, 'create'])->name('reviews.create');

    // Enregistrer l'avis
    Route::post('/', [ReviewController::class, 'store'])->name('reviews.store');
});

/**
 * Page de succès après soumission d'avis
 */
Route::get('/review/{review}/success', [ReviewController::class, 'success'])->name('reviews.success');
