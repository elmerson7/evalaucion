<?php

declare(strict_types=1);

namespace App\Application\Query;

class ListTasksQuery
{
    public function __construct(public readonly int $userId)
    {
    }
}