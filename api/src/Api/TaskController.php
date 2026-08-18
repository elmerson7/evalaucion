<?php

declare(strict_types=1);

namespace App\Api;

use App\Application\Bus;
use App\Application\Command\CompleteTaskCommand;
use App\Application\Command\CreateTaskCommand;
use App\Application\Command\DeleteTaskCommand;
use App\Application\Command\UpdateTaskCommand;
use App\Application\Query\ListTasksQuery;

class TaskController
{
    public function __construct(
        private Bus $bus,
        private AuthMiddleware $auth,
    ) {}

    public function index(): void
    {
        $tasks = $this->bus->handle(new ListTasksQuery($this->userId()));

        Response::json($tasks);
    }

    public function store(array $body): void
    {
        $task = $this->bus->handle(new CreateTaskCommand(
            $this->userId(),
            (string) ($body['title'] ?? ''),
            array_key_exists('description', $body) ? (string) $body['description'] : null,
            (bool) ($body['completed'] ?? false),
        ));

        Response::json($task->toArray(), 201);
    }

    public function update(int $id, array $body): void
    {
        $task = $this->bus->handle(new UpdateTaskCommand(
            $id,
            $this->userId(),
            (string) ($body['title'] ?? ''),
            array_key_exists('description', $body) ? (string) $body['description'] : null,
            (bool) ($body['completed'] ?? false),
        ));

        Response::json($task->toArray());
    }

    public function complete(int $id): void
    {
        $task = $this->bus->handle(new CompleteTaskCommand($id, $this->userId()));

        Response::json($task->toArray());
    }

    public function destroy(int $id): void
    {
        $this->bus->handle(new DeleteTaskCommand($id, $this->userId()));

        Response::json(null, 204);
    }

    private function userId(): int
    {
        return (int) $this->auth->user()['sub'];
    }
}