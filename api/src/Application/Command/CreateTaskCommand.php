<?php

declare(strict_types=1);

namespace App\Application\Command;

class CreateTaskCommand
{
    public function __construct(
        public readonly int $userId,
        public readonly string $title,
        public readonly ?string $description,
        public readonly bool $completed,
    ) {}
}