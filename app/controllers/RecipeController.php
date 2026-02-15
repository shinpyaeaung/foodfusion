<?php
require_once __DIR__ . '/../models/Recipe.php';

class RecipeController
{
    private Recipe $recipeModel;

    public function __construct(PDO $db)
    {
        $this->recipeModel = new Recipe($db);
    }

    public function index(): array
    {
        return $this->recipeModel->all();
    }

    public function featured(): array
    {
        return $this->recipeModel->featured();
    }
}
