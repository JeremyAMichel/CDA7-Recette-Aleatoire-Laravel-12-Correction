<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Recettes Aléatoires')</title>
    
    <!-- Assets avec Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-container">
        <!-- Navigation élégante -->
        <nav class="navbar">
            <div class="navbar-content">
                <a href="/" class="logo">
                    <span class="logo-icon">🍴</span>
                    <span class="logo-text">Recettes Aléatoires</span>
                </a>
            </div>
        </nav>

        <!-- Contenu principal -->
        <main class="main-content">
            @if (session('success'))
                <div class="alert alert--success fade-in-up">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert--error fade-in-up">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>