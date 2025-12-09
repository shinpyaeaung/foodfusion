<?php
class ContactMessage
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO contact_messages (name, email, message, created_at) VALUES (:name, :email, :message, NOW())');
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
        ]);
    }
}
