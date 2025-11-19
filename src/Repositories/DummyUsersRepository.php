<?php

namespace Project\Repositories;

use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
use Project\UUID;

class DummyUsersRepository implements UsersRepositoryInterface
{

    public function savePerson(Person $person): void
    {
        // TODO: Implement savePerson() method.
    }

    public function getPersonByUUID(UUID $uuid): Person
    {
        throw new UserNotFoundException("Not found");
    }

    public function getByPersonName(string $personName): Person
    {
        return new Person(
            UUID::random(),
            "user123",
            'password',
            new Name("first", "last")
        );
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