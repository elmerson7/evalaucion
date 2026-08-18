<?php

declare(strict_types=1);

namespace App\Application;

class Bus
{
    private array $handlers = [];

    public function register(string $message, object $handler): void
    {
        $this->handlers[$message] = $handler;
    }

    public function handle(object $message): mixed
    {
        $handler = $this->handlers[$message::class] ?? null;

        if ($handler === null) {
            throw new \RuntimeException('No handler for ' . $message::class);
        }

        return $handler($message);
    }
}