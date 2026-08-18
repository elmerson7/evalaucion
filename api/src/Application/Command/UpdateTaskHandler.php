<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\DomainException;
use App\Domain\Task;
use App\Domain\TaskRepository;

class UpdateTaskHandler
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function __invoke(UpdateTaskCommand $command): Task
    {
        $task = $this->findOwned($command->id, $command->userId);

        if (trim($command->title) === '') {
            throw new DomainException('El título es obligatorio', 422);
        }

        return $this->tasks->save(new Task(
            $task->id,
            $task->userId,
            trim($command->title),
            $command->description,
            $command->completed,
        ));
    }

    private function findOwned(int $id, int $userId): Task
    {
        $task = $this->tasks->findById($id);

        if ($task === null || $task->userId !== $userId) {
            throw new DomainException('Tarea no encontrada', 404);
        }

        return $task;
    }
}