<?php
class FailedLogin
{
    private PDO $db;
    private int $lockoutLimit = 3;
    private int $lockoutMinutes = 3;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function recordAttempt(string $email): void
    {
        $stmt = $this->db->prepare('INSERT INTO failed_logins (email, attempted_at) VALUES (:email, NOW())');
        $stmt->execute(['email' => $email]);
    }

    public function clearAttempts(string $email): void
    {
        $stmt = $this->db->prepare('DELETE FROM failed_logins WHERE email = :email');
        $stmt->execute(['email' => $email]);
    }

    public function isLockedOut(string $email): array
    {
        $window = $this->lockoutMinutes * 60;
        $stmt = $this->db->prepare('SELECT attempted_at FROM failed_logins WHERE email = :email AND attempted_at >= (NOW() - INTERVAL :window SECOND) ORDER BY attempted_at DESC');
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':window', $window, PDO::PARAM_INT);
        $stmt->execute();
        $attempts = $stmt->fetchAll();

        if (count($attempts) < $this->lockoutLimit) {
            return ['locked' => false, 'remaining' => 0];
        }

        $latest = new DateTime($attempts[0]['attempted_at']);
        $lockoutEnds = clone $latest;
        $lockoutEnds->modify('+' . $this->lockoutMinutes . ' minutes');
        $remaining = $lockoutEnds->getTimestamp() - time();

        if ($remaining > 0) {
            return ['locked' => true, 'remaining' => $remaining];
        }

        $this->clearAttempts($email);
        return ['locked' => false, 'remaining' => 0];
    }
}
