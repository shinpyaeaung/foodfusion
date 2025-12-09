<?php
require_once __DIR__ . '/../models/CookbookPost.php';

class CookbookController
{
    private CookbookPost $cookbookModel;

    public function __construct(PDO $db)
    {
        $this->cookbookModel = new CookbookPost($db);
    }

    public function index(): array
    {
        return $this->cookbookModel->latest();
    }

    public function store(array $data): array
    {
        if (empty($data['title']) || empty($data['content']) || empty($data['author_name'])) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }

        $created = $this->cookbookModel->create($data);
        return ['success' => $created, 'message' => $created ? 'Recipe shared with the community!' : 'Unable to save recipe.'];
    }
}
