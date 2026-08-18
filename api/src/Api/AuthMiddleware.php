<?php

declare(strict_types=1);

namespace App\Api;

use App\Infrastructure\Auth\JwtService;

class AuthMiddleware
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function user(): array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (!preg_match('/Bearer\s+(\S+)/', $header, $matches)) {
            Response::error('No autorizado', 401);
        }

        try {
            return $this->jwt->decode($matches[1]);
        } catch (\Throwable) {
            Response::error('No autorizado', 401);
        }
    }
}