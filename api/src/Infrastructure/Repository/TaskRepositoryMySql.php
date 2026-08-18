<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Task;
use App\Domain\TaskRepository;
use PDO;

class TaskRepositoryMySql implements TaskRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id): ?Task
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);

        return $this->map($stmt->fetch());
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);

        return array_map(fn (array $row) => $this->map($row), $stmt->fetchAll());
    }

    public function save(Task $task): Task
    {
        if ($task->id === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO tasks (user_id, title, description, completed) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$task->userId, $task->title, $task->description, (int) $task->completed]);

            return new Task(
                (int) $this->pdo->lastInsertId(),
                $task->userId,
                $task->title,
                $task->description,
                $task->completed,
            );
        }

        $stmt = $this->pdo->prepare('UPDATE tasks SET title = ?, description = ?, completed = ? WHERE id = ?');
        $stmt->execute([$task->title, $task->description, (int) $task->completed, $task->id]);

        return new Task(
            $task->id,
            $task->userId,
            $task->title,
            $task->description,
            $task->completed,
        );
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
    }

    private function map(array|false $row): ?Task
    {
        if ($row === false) {
            return null;
        }

        return new Task(
            (int) $row['id'],
            (int) $row['user_id'],
            $row['title'],
            $row['description'],
            (bool) $row['completed'],
            $row['created_at'],
            $row['updated_at'],
        );
    }
}