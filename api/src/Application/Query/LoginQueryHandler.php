<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\DomainException;
use App\Domain\User;
use App\Domain\UserRepository;
use App\Infrastructure\Auth\PasswordHasher;

class LoginQueryHandler
{
    public function __construct(
        private UserRepository $users,
        private PasswordHasher $hasher,
    ) {}

    public function __invoke(LoginQuery $query): User
    {
        $user = $this->users->findByEmail(strtolower(trim($query->email)));

        if ($user === null || !$this->hasher->verify($query->password, $user->password)) {
            throw new DomainException('Credenciales inválidas', 401);
        }

        return $user;
    }
}