<?php

namespace Project\Repositories;

use Project\Exceptions\UserNotFoundException;
use Project\Person;
use Project\UUID;

class InMemoryUsersRepository implements UsersRepositoryInterface
{
    /**
     * @var Person[]
     */
    private array $users = [];
    /**
     * @param Person $user
     */
    public function savePerson(Person $user): void
    {
        $this->users[] = $user;
    }
    /**
     * @param UUID $uuid
     * @return Person
     * @throws UserNotFoundException
     */
    public function getPersonByUUID(UUID $uuid): Person
    {
        foreach ($this->users as $user) {
            if ($user->getUUID() === $uuid) {
                return $user;
            }
        }
        throw new UserNotFoundException("User not found: $uuid");
    }

    public function getByPersonName(string $personName): Person
    {
        foreach ($this->users as $user) {
            if ($user->__toString() === $personName) {
                return $user;
            }
        }
        throw new UserNotFoundException("User not found: $personName");
    }

    public function updatePersonInfo(array $personNewProps): void
    {
        // TODO: Implement updatePersonInfo() method.
    }

    public function deletePerson(UUID $uuid): void
    {
        // TODO: Implement deletePerson() method.
    }
}