<?php

declare(strict_types=1);

namespace App\Application\Command;

class UpdateTaskCommand
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $title,
        public readonly ?string $description,
        public readonly bool $completed,
    ) {}
}