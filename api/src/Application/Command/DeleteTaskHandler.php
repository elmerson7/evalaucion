<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\DomainException;
use App\Domain\Task;
use App\Domain\TaskRepository;

class DeleteTaskHandler
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function __invoke(DeleteTaskCommand $command): void
    {
        $task = $this->tasks->findById($command->id);

        if ($task === null || $task->userId !== $command->userId) {
            throw new DomainException('Tarea no encontrada', 404);
        }

        $this->tasks->delete($task->id);
    }
}