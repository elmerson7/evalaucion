<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\User;
use App\Domain\UserRepository;
use PDO;

class UserRepositoryMySql implements UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);

        return $this->map($stmt->fetch());
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $this->map($stmt->fetch());
    }

    public function save(User $user): User
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$user->name, $user->email, $user->password]);

        return new User(
            (int) $this->pdo->lastInsertId(),
            $user->name,
            $user->email,
            $user->password,
        );
    }

    private function map(array|false $row): ?User
    {
        if ($row === false) {
            return null;
        }

        return new User(
            (int) $row['id'],
            $row['name'],
            $row['email'],
            $row['password'],
            $row['created_at'],
        );
    }
}