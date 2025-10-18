<?php

namespace Project\Commands;

use Project\Exceptions\ArgumentsException;
use Project\Exceptions\CommandException;
use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class CreatePersonCommand
{
    // Команда зависит от контракта репозитория пользователей,
    // а не от конкретной реализации
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ) {}

    /**
     * @throws CommandException
     * @throws ArgumentsException
     */
    public function handle(Arguments $arguments): void
    {
        $username = $arguments->get('username');
        if ($this->userExists($username)) {
            throw new CommandException("User already exists: $username");
        }
        $this->usersRepository->savePerson(new Person(
            UUID::random(),
            $username,
            new Name($arguments->get('first_name'), $arguments->get('last_name'))
        ));
    }

    private function parseRawInput(array $rawInput): array
    {
        $input = [];
        foreach ($rawInput as $argument) {
            $parts = explode('=', $argument);
            if (count($parts) !== 2) {
                continue;
            }
            $input[$parts[0]] = $parts[1];
        }
        foreach (['username', 'first_name', 'last_name'] as $argument) {
            if (!array_key_exists($argument, $input)) {
                throw new CommandException(
                    "No required argument provided: $argument"
                );
            }
            if (empty($input[$argument])) {
                throw new CommandException(
                    "Empty argument provided: $argument"
                );
            }
        }
        return $input;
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