@extends('layouts.app')

@section('title', $recipe ? $recipe->name . ' - Recettes Aléatoires' : 'Aucune recette - Recettes Aléatoires') 

@section('content')
        <div class="fade-in-up">
            @if ($recipe)
                <!-- En-tête de la recette -->
                <div class="card">
                    <h1 class="card__title">{{ $recipe->name }}</h1>

                    <div class="recipe-info">
                        <div class="recipe-info__item">
                            <div class="recipe-info__label">⏱️ Temps de préparation</div>
                            <div class="recipe-info__value">{{ $recipe->preparation_time }}</div>
                        </div>
                        <div class="recipe-info__item">
                            <div class="recipe-info__label">🍳 Temps de cuisson</div>
                            <div class="recipe-info__value">{{ $recipe->cooking_time }}</div>
                        </div>
                        <div class="recipe-info__item">
                            <div class="recipe-info__label">👥 Portions</div>
                            <div class="recipe-info__value">{{ $recipe->serves }}
                                personne{{ $recipe->serves > 1 ? 's' : '' }}
                            </div>
                        </div>
                        <div class="recipe-info__item">
                            <div class="recipe-info__label">⭐ Note moyenne</div>
                            <div class="recipe-info__value">
                                @if ($recipe->average_rating)
                                    {{ number_format($recipe->average_rating, 1) }}/5
                                    <div style="color: #fbbf24; font-size: 1rem; margin-top: 0.25rem;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= floor($recipe->average_rating))
                                                ★
                                            @elseif($i <= $recipe->average_rating)
                                                ☆
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </div>
                                @else
                                    <span style="color: var(--text-muted);">Pas encore notée</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div
                        style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-10); flex-wrap: wrap;">
                        <a href="{{ route('recipes.index') }}" class="btn btn--large">
                            🎲 Nouvelle recette aléatoire
                        </a>
                        <a href="{{ route('reviews.create', $recipe->id) }}" class="btn btn--secondary btn--large">
                            ⭐ Noter cette recette
                        </a>
                    </div>
                </div>

                <!-- Section Ingrédients -->
                <div class="card">
                    <h2 class="card__subtitle">
                        🥕 Ingrédients
                    </h2>

                    <ul class="ingredient-list">
                        @foreach ($recipe->ingredients as $ingredient)
                            <li class="ingredient-list__item">
                                {{ $ingredient->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($recipe->reviews && $recipe->reviews->count() > 0)
                    <div class="reviews-section">
                        <h3 class="reviews-section__title">
                            Avis de la communauté
                        </h3>

                        <div class="reviews-stats">
                            <div class="reviews-stats__average">
                                {{ number_format($recipe->average_rating, 1) }}/5
                            </div>
                            <div class="reviews-stats__stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $recipe->average_rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                            <div class="reviews-stats__count">
                                Basé sur {{ $recipe->reviews->count() }}
                                {{ $recipe->reviews->count() > 1 ? 'avis' : 'avis' }}
                            </div>
                        </div>

                        <div class="reviews-list">
                            @foreach ($recipe->reviews as $review)
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="review-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                            <span
                                                style="color: var(--text-muted); font-size: var(--font-size-sm); margin-left: var(--space-2);">
                                                {{ $review->rating }}/5
                                            </span>
                                        </div>
                                        <div class="review-date">
                                            {{ $review->created_at->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="review-comment">
                                        {{ $review->comment }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="reviews-section">
                        <h3 class="reviews-section__title">
                            Avis de la communauté
                        </h3>
                        <div class="no-reviews">
                            Aucun avis pour le moment. Soyez le premier à tester cette recette !
                        </div>
                    </div>
                @endif
            @else
                <div class="card card--center">
                    <div class="success-celebration">
                        <div class="success-icon">�</div>
                        <h2 class="success-title" style="color: var(--error-color);">
                            Aucune recette disponible
                        </h2>
                        <p class="success-subtitle">
                            La base de données ne contient aucune recette pour le moment.
                        </p>
                        <div class="text-center mt-6">
                            <p style="margin-bottom: var(--space-4); color: var(--text-muted);">
                                Importez les recettes avec la commande suivante :
                            </p>
                            <code
                                style="background-color: var(--bg-secondary); padding: var(--space-4); border-radius: var(--border-radius-md); display: inline-block; font-family: 'SF Mono', 'Monaco', monospace; border: 1px solid var(--gray-200);">
                                php artisan recipes:import
                            </code>
                        </div>
                    </div>
                </div>
            @endif
        @endsection
