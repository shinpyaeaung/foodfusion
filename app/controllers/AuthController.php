<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/FailedLogin.php';

class AuthController
{
    private User $userModel;
    private FailedLogin $failedLogin;

    public function __construct(PDO $db)
    {
        $this->userModel = new User($db);
        $this->failedLogin = new FailedLogin($db);
    }

    public function register(array $data): array
    {
        $required = ['first_name', 'last_name', 'email', 'password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => 'All fields are required.'];
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email address'];
        }

        if ($this->userModel->findByEmail($data['email'])) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        $created = $this->userModel->create($data);
        return ['success' => $created, 'message' => $created ? 'Registration successful. You can log in now.' : 'Registration failed.'];
    }

    public function login(array $data): array
    {
        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Email and password are required.'];
        }

        $lock = $this->failedLogin->isLockedOut($data['email']);
        if ($lock['locked']) {
            $minutes = ceil($lock['remaining'] / 60);
            return ['success' => false, 'message' => "Too many attempts. Try again in {$minutes} minute(s)."];
        }

        $user = $this->userModel->authenticate($data['email'], $data['password']);
        if ($user) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
            ];
            $this->failedLogin->clearAttempts($data['email']);
            return ['success' => true, 'message' => 'Welcome back!'];
        }

        $this->failedLogin->recordAttempt($data['email']);
        return ['success' => false, 'message' => 'Invalid credentials.'];
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
