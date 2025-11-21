<?php

namespace Project\Commands;

use Project\Exceptions\ArgumentsException;
use Project\Exceptions\CommandException;
use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class CreatePersonCommand
{
    // Команда зависит от контракта репозитория пользователей,
    // а не от конкретной реализации
    public function __construct(
        private UsersRepositoryInterface $usersRepository,
        private LoggerInterface $logger
    ) {}

    /**
     * @throws CommandException
     * @throws ArgumentsException
     */
    public function handle(Arguments $arguments): void
    {
        $this->logger->info("Create user command started");

        $username = $arguments->get('username');

        if ($this->userExists($username)) {
            $this->logger->warning("User already exists: $username");
            throw new CommandException("User already exists: $username");
        }

        $user = Person::createFrom(
            $username,
            $arguments->get('password'),
            new Name(
                $arguments->get('first_name'),
                $arguments->get('last_name')
            )
        );

        $this->usersRepository->savePerson($user);

        $this->logger->info("User created: " . $user->getUUID());
    }

    private function userExists(string $personName): bool
    {
        try {
            // Пытаемся получить пользователя из репозитория
            $this->usersRepository->getByPersonName($personName);
        } catch (UserNotFoundException $e) {
            return false;
        }
        return true;
    }
}