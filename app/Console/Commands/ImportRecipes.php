<?php

namespace App\Console\Commands;

use App\Interfaces\Repository\IngredientRepositoryInterface;
use App\Interfaces\Repository\RecipeRepositoryInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportRecipes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recipes:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importer les recettes depuis le fichier JSON';

    /**
     * Constructor
     */
    public function __construct(
        private RecipeRepositoryInterface $recipeRepository,
        private IngredientRepositoryInterface $ingredientRepository
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Début de l\'importation des recettes...');

        try {
            // Lire le fichier JSON
            if (!Storage::disk('local')->exists('data/recipes.json')) {
                $this->error('❌ Le fichier recipes.json n\'existe pas dans storage/app/data/');
                return Command::FAILURE;
            }

            $jsonContent = Storage::disk('local')->get('data/recipes.json');
            $data = json_decode($jsonContent, true);

            if (!$data || !isset($data['recipes'])) {
                $this->error('❌ Format de fichier JSON invalide');
                return Command::FAILURE;
            }

            $this->info('📋 Trouvé ' . count($data['recipes']) . ' recette(s) dans le fichier JSON');

            $importedCount = 0;
            $skippedCount = 0;

            foreach ($data['recipes'] as $recipeData) {
                // Vérifier si la recette existe déjà
                $existingRecipe = $this->recipeRepository->findByName($recipeData['name']);

                if (!$existingRecipe) {
                    // Créer la recette
                    $recipe = $this->recipeRepository->create([
                        'name' => $recipeData['name'],
                        'preparation_time' => $recipeData['preparationTime'],
                        'cooking_time' => $recipeData['cookingTime'],
                        'serves' => $recipeData['serves']
                    ]);

                    // Créer et associer les ingrédients
                    foreach ($recipeData['ingredients'] as $ingredientName) {
                        $ingredient = $this->ingredientRepository->findOrCreateByName($ingredientName);
                        $recipe->ingredients()->attach($ingredient->id);
                    }

                    $importedCount++;
                    $this->line("✅ Recette importée : {$recipeData['name']} avec " . count($recipeData['ingredients']) . " ingrédient(s)");
                } else {
                    $skippedCount++;
                    $this->line("⚠️  Recette déjà existante : {$recipeData['name']}");
                }
            }

            $this->newLine();
            $this->info("🎉 Importation terminée !");
            $this->info("📊 Statistiques :");
            $this->info("   - Recettes importées : {$importedCount}");
            $this->info("   - Recettes ignorées (existantes) : {$skippedCount}");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("💥 Erreur lors de l'importation : " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
