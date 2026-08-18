<?php

declare(strict_types=1);

namespace App\Domain;

interface TaskRepository
{
    public function findById(int $id): ?Task;

    public function findByUser(int $userId): array;

    public function save(Task $task): Task;

    public function delete(int $id): void;
}