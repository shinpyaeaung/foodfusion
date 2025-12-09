<?php
class CookbookPost
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function latest(int $limit = 10): array
    {
        $stmt = $this->db->prepare('SELECT * FROM cookbook_posts ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO cookbook_posts (title, content, author_name, created_at) VALUES (:title, :content, :author, NOW())');
        return $stmt->execute([
            'title' => $data['title'],
            'content' => $data['content'],
            'author' => $data['author_name'],
        ]);
    }
}
