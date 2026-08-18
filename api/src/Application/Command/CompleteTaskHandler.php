<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\DomainException;
use App\Domain\Task;
use App\Domain\TaskRepository;

class CompleteTaskHandler
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function __invoke(CompleteTaskCommand $command): Task
    {
        $task = $this->tasks->findById($command->id);

        if ($task === null || $task->userId !== $command->userId) {
            throw new DomainException('Tarea no encontrada', 404);
        }

        return $this->tasks->save(new Task(
            $task->id,
            $task->userId,
            $task->title,
            $task->description,
            true,
        ));
    }
}