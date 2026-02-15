<?php
require_once __DIR__ . '/../models/ContactMessage.php';

class ContactController
{
    private ContactMessage $messageModel;

    public function __construct(PDO $db)
    {
        $this->messageModel = new ContactMessage($db);
    }

    public function store(array $data): array
    {
        if (empty($data['name']) || empty($data['email']) || empty($data['message'])) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please provide a valid email'];
        }

        $saved = $this->messageModel->create($data);
        return ['success' => $saved, 'message' => $saved ? 'Thanks for reaching out! We will reply soon.' : 'Message not saved.'];
    }
}
