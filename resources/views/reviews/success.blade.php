@extends('layouts.app')

@section('title', 'Avis enregistré avec succès !')

@section('content')
    <div class="fade-in-up">
        <div class="card card--center">
            <div class="success-celebration">
                <div class="success-icon" style="position: relative;">
                    ✅
                    <!-- Particules d'animation -->
                    <div
                        style="position: absolute; top: -20px; left: -20px; font-size: 1.5rem; animation: sparkle 2s ease-in-out infinite; animation-delay: 0s;">
                        ✨</div>
                    <div
                        style="position: absolute; top: -10px; right: -25px; font-size: 1.2rem; animation: sparkle 2s ease-in-out infinite; animation-delay: 0.7s;">
                        🎉</div>
                    <div
                        style="position: absolute; bottom: -15px; left: -15px; font-size: 1rem; animation: sparkle 2s ease-in-out infinite; animation-delay: 1.4s;">
                        ⭐</div>
                </div>

                <h1 class="success-title">
                    Merci pour votre retour !
                </h1>

                <p class="success-subtitle">
                    Votre avis a été publié avec succès et enrichit notre communauté culinaire. 🍴
                </p>
            </div>

            <div class="review-summary">
                <h3 class="review-summary__title">📝 Récapitulatif de votre avis</h3>

                <div
                    style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: var(--space-6); border-radius: var(--border-radius-lg); margin: var(--space-6) 0; border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: var(--shadow-md);">
                    <h4
                        style="color: var(--primary-solid); font-size: var(--font-size-xl); font-weight: 600; margin-bottom: var(--space-4); text-align: center;">
                        {{ $review->recipe->name }}
                    </h4>

                    <div class="review-summary__rating">
                        <div style="margin-bottom: var(--space-4); text-align: center;">
                            <span
                                style="font-weight: 600; color: var(--text-primary); font-size: var(--font-size-lg);">Votre
                                note :</span>
                        </div>
                        <div
                            style="color: #fbbf24; font-size: 2rem; margin-bottom: var(--space-3); text-align: center; filter: drop-shadow(0 2px 4px rgba(251, 191, 36, 0.3));">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        <div
                            style="color: var(--text-muted); font-size: var(--font-size-base); text-align: center; font-weight: 500;">
                            {{ $review->rating }}/5 étoiles
                            @if ($review->rating == 5)
                                - Excellent ! 🌟
                            @elseif($review->rating == 4)
                                - Très bien ! 👍
                            @elseif($review->rating == 3)
                                - Correct 👌
                            @elseif($review->rating == 2)
                                - Moyen 😐
                            @else
                                - À améliorer 😕
                            @endif
                        </div>
                    </div>

                    @if ($review->comment)
                        <div style="margin-top: var(--space-8);">
                            <div
                                style="font-weight: 600; color: var(--text-primary); margin-bottom: var(--space-4); font-size: var(--font-size-lg); text-align: center;">
                                💬 Votre commentaire :
                            </div>
                            <div class="review-summary__comment">
                                "{{ $review->comment }}"
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div
                style="display: flex; gap: var(--space-4); justify-content: center; margin: var(--space-10) 0; flex-wrap: wrap;">
                <a href="{{ route('recipes.index') }}" class="btn btn--large">
                    🎲 Découvrir une autre recette
                </a>
                <a href="{{ route('recipes.show', $review->recipe->id) }}" class="btn btn--outline btn--large">
                    👁️ Retour à la recette
                </a>
            </div>

            <!-- Message de remerciement -->
            <div
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: var(--space-6); border-radius: var(--border-radius-lg); margin-top: var(--space-8); box-shadow: var(--shadow-md); position: relative; overflow: hidden;">
                <div
                    style="position: absolute; top: -50%; right: -50%; width: 100%; height: 100%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); transform: rotate(45deg);">
                </div>
                <p
                    style="margin: 0; text-align: center; font-size: var(--font-size-base); font-weight: 500; position: relative; z-index: 1;">
                    💝 Vos avis nous aident à améliorer l'expérience de tous les passionnés de cuisine !
                </p>
            </div>
        </div>
    </div>

    <!-- Styles et animations pour les effets visuels -->
    <style>
        @keyframes sparkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(0.5) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.2) rotate(180deg);
            }
        }

        @keyframes confetti {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(100px) rotate(360deg);
                opacity: 0;
            }
        }

        .success-celebration {
            position: relative;
        }

        .success-celebration::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 40px;
            background: linear-gradient(to bottom, transparent, var(--primary-solid), transparent);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0;
                transform: translateX(-50%) scaleY(0);
            }

            50% {
                opacity: 1;
                transform: translateX(-50%) scaleY(1);
            }
        }

        /* Animation d'entrée pour le récapitulatif */
        .review-summary {
            animation: slideInUp 0.8s ease-out 0.3s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Effet hover pour les boutons */
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        /* Animation des étoiles */
        .review-summary__rating div:nth-child(2) {
            animation: starGlow 2s ease-in-out infinite alternate;
        }

        @keyframes starGlow {
            from {
                filter: drop-shadow(0 2px 4px rgba(251, 191, 36, 0.3));
            }

            to {
                filter: drop-shadow(0 4px 8px rgba(251, 191, 36, 0.6));
            }
        }
    </style>

    <!-- Script pour animations supplémentaires -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation de confettis
            function createConfetti() {
                const confettiContainer = document.createElement('div');
                confettiContainer.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1000;
        `;
                document.body.appendChild(confettiContainer);

                const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f9ca24', '#f0932b', '#eb4d4b', '#6c5ce7'];
                const emojis = ['🎉', '🎊', '⭐', '✨', '🌟', '💫'];

                for (let i = 0; i < 30; i++) {
                    const confetti = document.createElement('div');
                    const isEmoji = Math.random() > 0.5;

                    if (isEmoji) {
                        confetti.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                        confetti.style.fontSize = Math.random() * 20 + 10 + 'px';
                    } else {
                        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                        confetti.style.width = confetti.style.height = Math.random() * 10 + 5 + 'px';
                        confetti.style.borderRadius = '50%';
                    }

                    confetti.style.cssText += `
                position: absolute;
                left: ${Math.random() * 100}%;
                top: -20px;
                animation: confetti ${Math.random() * 3 + 2}s ease-out forwards;
                animation-delay: ${Math.random() * 2}s;
            `;

                    confettiContainer.appendChild(confetti);
                }

                // Nettoyer après animation
                setTimeout(() => {
                    document.body.removeChild(confettiContainer);
                }, 5000);
            }

            // Lancer confetti après un court délai
            setTimeout(createConfetti, 500);

            // Animation des éléments au scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            document.querySelectorAll('.card, .btn').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s ease';
                observer.observe(el);
            });
        });
    </script>
@endsection
