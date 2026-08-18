<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Task;
use App\Domain\TaskRepository;

class ListTasksQueryHandler
{
    public function __construct(private TaskRepository $tasks)
    {
    }

    public function __invoke(ListTasksQuery $query): array
    {
        return array_map(
            fn (Task $task) => $task->toArray(),
            $this->tasks->findByUser($query->userId),
        );
    }
}