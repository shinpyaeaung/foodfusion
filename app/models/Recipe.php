<?php
class Recipe
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM recipes ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function featured(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT * FROM recipes ORDER BY popularity DESC, created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
