<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\DomainException;
use App\Domain\Task;
use App\Domain\TaskRepository;

class CreateTaskHandler
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function __invoke(CreateTaskCommand $command): Task
    {
        if (trim($command->title) === '') {
            throw new DomainException('El título es obligatorio', 422);
        }

        $task = new Task(
            null,
            $command->userId,
            trim($command->title),
            $command->description,
            $command->completed,
        );

        return $this->tasks->save($task);
    }
}