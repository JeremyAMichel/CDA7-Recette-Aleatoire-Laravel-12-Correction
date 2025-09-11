<?php

namespace App\Providers;

use App\Interfaces\Repository\IngredientRepositoryInterface;
use App\Interfaces\Repository\RecipeRepositoryInterface;
use App\Interfaces\Repository\ReviewRepositoryInterface;
use App\Repositories\IngredientRepository;
use App\Repositories\RecipeRepository;
use App\Repositories\ReviewRepository;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistrer des repositories
        $this->app->bind(RecipeRepositoryInterface::class, RecipeRepository::class);
        $this->app->bind(ReviewRepositoryInterface::class, ReviewRepository::class);
        $this->app->bind(IngredientRepositoryInterface::class, IngredientRepository::class);
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
