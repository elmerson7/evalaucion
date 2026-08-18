<?php

declare(strict_types=1);

namespace App\Api;

use App\Application\Bus;
use App\Application\Command\RegisterUserCommand;
use App\Application\Query\LoginQuery;
use App\Infrastructure\Auth\JwtService;

class AuthController
{
    public function __construct(
        private Bus $bus,
        private JwtService $jwt,
    ) {}

    public function register(array $body): void
    {
        $user = $this->bus->handle(new RegisterUserCommand(
            (string) ($body['name'] ?? ''),
            (string) ($body['email'] ?? ''),
            (string) ($body['password'] ?? ''),
        ));

        Response::json($user->toArray(), 201);
    }

    public function login(array $body): void
    {
        $user = $this->bus->handle(new LoginQuery(
            (string) ($body['email'] ?? ''),
            (string) ($body['password'] ?? ''),
        ));

        Response::json(['token' => $this->jwt->issue($user->toArray())]);
    }
}