<?php
// UserModel - database queries for user accounts and profile settings

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, full_name, email, phone, password_hash, role, instant_booking
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, full_name, email, phone, role, instant_booking
             FROM users WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getPasswordHashById(int $id): ?string
    {
        $stmt = $this->pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? (string) $row['password_hash'] : null;
    }

    public function emailExistsForOtherUser(string $email, int $excludeUserId): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        $stmt->execute([$email, $excludeUserId]);
        return (bool) $stmt->fetch();
    }

    public function createUser(string $fullName, string $email, string $passwordHash, string $role): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$fullName, $email, $passwordHash, $role]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateProfile(int $userId, string $fullName, string $email, string $phone): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?'
        );
        $stmt->execute([$fullName, $email, $phone, $userId]);
    }

    public function updatePassword(int $userId, string $newPasswordHash): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$newPasswordHash, $userId]);
    }

    public function updateInstantBooking(int $hostId, int $enabled): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET instant_booking = ? WHERE id = ? AND role = ?');
        $stmt->execute([$enabled ? 1 : 0, $hostId, 'Host']);
    }
}
