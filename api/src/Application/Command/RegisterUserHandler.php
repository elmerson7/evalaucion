<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\DomainException;
use App\Domain\User;
use App\Domain\UserRepository;
use App\Infrastructure\Auth\PasswordHasher;

class RegisterUserHandler
{
    public function __construct(
        private UserRepository $users,
        private PasswordHasher $hasher,
    ) {}

    public function __invoke(RegisterUserCommand $command): User
    {
        if ($command->name === '' || $command->email === '') {
            throw new DomainException('El nombre y el email son obligatorios', 422);
        }

        if (!filter_var($command->email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('El email no es válido', 422);
        }

        if (strlen($command->password) < 6) {
            throw new DomainException('La contraseña debe tener al menos 6 caracteres', 422);
        }

        if ($this->users->findByEmail($command->email) !== null) {
            throw new DomainException('El email ya está registrado', 409);
        }

        $user = new User(
            null,
            trim($command->name),
            strtolower(trim($command->email)),
            $this->hasher->hash($command->password),
        );

        return $this->users->save($user);
    }
}