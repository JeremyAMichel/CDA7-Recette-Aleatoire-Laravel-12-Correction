@extends('layouts.app')

@section('title', 'Donner mon avis sur ' . $recipe->name)

@section('content')
    <div class="fade-in-up">
        <div class="card">
            <h1 class="card__title">
                ⭐ Évaluer cette recette
            </h1>

            <div class="review-summary">
                <h3 class="review-summary__title">{{ $recipe->name }}</h3>
                <p
                    style="color: var(--text-muted); margin: 0; text-align: center; font-style: italic; font-size: var(--font-size-lg);">
                    Vous avez testé cette recette ? Partagez votre retour d'expérience avec la communauté !
                </p>
            </div>

            @if ($recipe->reviews && $recipe->reviews->count() > 0)
                <div class="reviews-stats" style="margin: var(--space-8) 0;">
                    <div class="reviews-stats__count"
                        style="margin-bottom: var(--space-2); font-size: var(--font-size-base); color: var(--text-muted);">
                        {{ $recipe->reviews->count() }} {{ $recipe->reviews->count() > 1 ? 'avis' : 'avis' }} déjà publiés
                    </div>
                    <div class="reviews-stats__average">{{ number_format($recipe->average_rating, 1) }}</div>
                    <div class="reviews-stats__stars">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $recipe->average_rating)
                                ★
                            @else
                                ☆
                            @endif
                        @endfor
                    </div>
                </div>
            @endif

            <form action="{{ route('reviews.store', $recipe->id) }}" method="POST" style="margin-top: var(--space-10);">
                @csrf

                <!-- Section notation -->
                <div class="form-group">
                    <label for="rating" class="form-label">🌟 Note générale</label>
                    <div class="rating-container">
                        <div class="rating-stars" id="rating-stars">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="rating"
                                    value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                                <label for="star{{ $i }}">★</label>
                            @endfor
                        </div>
                        <div class="rating-help">Cliquez pour noter de 1 à 5 étoiles</div>
                    </div>
                </div>

                <!-- Section commentaire -->
                <div class="form-group">
                    <label for="comment" class="form-label">💬 Votre commentaire</label>
                    <textarea id="comment" name="comment" class="form-control form-control--textarea"
                        placeholder="Décrivez votre expérience : facilité de réalisation, goût, présentation, temps de préparation réel... (minimum 10 caractères)"
                        required minlength="10">{{ old('comment') }}</textarea>
                    <div style="margin-top: var(--space-2); font-size: var(--font-size-sm); color: var(--text-muted);">
                        💡 Partagez des détails utiles pour aider les autres cuisiniers !
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div
                    style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-10); flex-wrap: wrap;">
                    <button type="submit" class="btn btn--success btn--large">
                        ✅ Publier mon avis
                    </button>
                    <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn--outline btn--large">
                        ❌ Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Script pour les interactions des étoiles -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.rating-stars input[type="radio"]');
            const labels = document.querySelectorAll('.rating-stars label');
            const ratingHelp = document.querySelector('.rating-help');

            // Textes d'aide pour chaque note
            const helpTexts = {
                1: "⭐ Décevant - Cette recette ne m'a pas plu",
                2: "⭐⭐ Moyen - Quelques points à améliorer",
                3: "⭐⭐⭐ Correct - Une recette acceptable",
                4: "⭐⭐⭐⭐ Très bien - Je la recommande !",
                5: "⭐⭐⭐⭐⭐ Excellent - Un vrai délice !"
            };

            // Fonction pour mettre à jour l'affichage des étoiles
            function updateStars(rating = 0) {
                labels.forEach((label, index) => {
                    const starValue = parseInt(stars[index].value);
                    if (starValue <= rating) {
                        label.style.color = '#fbbf24';
                        label.style.transform = 'scale(1.2)';
                        label.style.textShadow = '0 0 10px rgba(251, 191, 36, 0.5)';
                    } else {
                        label.style.color = 'var(--gray-300)';
                        label.style.transform = 'scale(1)';
                        label.style.textShadow = 'none';
                    }
                });

                // Mettre à jour le texte d'aide
                if (rating > 0) {
                    ratingHelp.textContent = helpTexts[rating];
                    ratingHelp.style.color = '#fbbf24';
                    ratingHelp.style.fontWeight = '600';
                } else {
                    ratingHelp.textContent = 'Cliquez pour noter de 1 à 5 étoiles';
                    ratingHelp.style.color = 'var(--text-muted)';
                    ratingHelp.style.fontWeight = '400';
                }
            }

            // Initialiser l'affichage avec la valeur sélectionnée
            const checkedInput = document.querySelector('.rating-stars input[type="radio"]:checked');
            if (checkedInput) {
                updateStars(parseInt(checkedInput.value));
            }

            // Gérer les interactions des étoiles
            labels.forEach((label, index) => {
                const input = stars[index];
                const starValue = parseInt(input.value);

                // Survol
                label.addEventListener('mouseover', function() {
                    updateStars(starValue);
                });

                // Sortie de survol
                label.addEventListener('mouseout', function() {
                    const checkedInput = document.querySelector(
                        '.rating-stars input[type="radio"]:checked');
                    const checkedValue = checkedInput ? parseInt(checkedInput.value) : 0;
                    updateStars(checkedValue);
                });

                // Clic avec animation
                label.addEventListener('click', function() {
                    input.checked = true;
                    updateStars(starValue);

                    // Animation de confirmation
                    label.style.transform = 'scale(1.5)';
                    setTimeout(() => {
                        label.style.transform = 'scale(1.2)';
                    }, 150);
                });
            });

            // Animation d'entrée pour les éléments du formulaire
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                group.style.transition = 'all 0.5s ease';

                setTimeout(() => {
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, index * 200 + 300);
            });

            // Validation en temps réel du commentaire
            const commentTextarea = document.getElementById('comment');
            const minLength = 10;

            commentTextarea.addEventListener('input', function() {
                const length = this.value.length;
                const parent = this.closest('.form-group');
                let counter = parent.querySelector('.char-counter');

                if (!counter) {
                    counter = document.createElement('div');
                    counter.className = 'char-counter';
                    counter.style.cssText =
                        'margin-top: var(--space-2); font-size: var(--font-size-sm); text-align: right;';
                    parent.appendChild(counter);
                }

                if (length < minLength) {
                    counter.textContent = `${length}/${minLength} caractères minimum`;
                    counter.style.color = 'var(--danger)';
                    this.style.borderColor = '#ef4444';
                } else {
                    counter.textContent = `${length} caractères - Parfait ! 👍`;
                    counter.style.color = 'var(--success)';
                    this.style.borderColor = '#10b981';
                }
            });
        });
    </script>
@endsection
