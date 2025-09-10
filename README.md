# CDA7-Recette-Aleatoire-Laravel-12-Correction

Ce projet est une correction du TP "Recette Aléatoire" réalisé avec Laravel 12.

## Prérequis

- PHP >= 8.2
- Composer
- Node.js & npm
- Un serveur de base de données (MySQL recommandé)

## Installation

1. **Cloner le projet**

```sh
git clone https://github.com/JeremyAMichel/CDA7-Recette-Aleatoire-Laravel-12-Correction
cd recettes-aleatoires-correction
```

2. **Installer les dépendances PHP**

```sh
composer install
```

3. **Installer les dépendances JavaScript**

```sh
npm install
```

4. **Configurer l'environnement**

Copier le fichier `.env.example` en `.env` :

```sh
cp .env.example .env
```

Modifier les variables du fichier `.env` selon votre configuration (base de données, etc).

5. **Générer la clé d'application**

```sh
php artisan key:generate
```

6. **Créer la base de données et lancer les migrations**

Créer une base de données vide avec le même nom renseigné dans votre `.env` puis lancer :

```sh
php artisan migrate:fresh
```

7. **Lancer le serveur de développement**

```sh
php artisan serve
```

8. **Lancer le build front (Vite)**

Dans un autre terminal :

```sh
npm run dev
```

## Accéder à l'application

Ouvrir http://localhost:8000 dans votre navigateur.

---
Pour toute question, contactez votre formateur.