<?php

declare(strict_types=1);

namespace App\Application\Command;

class DeleteTaskCommand
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
    ) {}
}