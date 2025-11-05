<?php

namespace Project\Repositories;

use Project\Person;
use Project\UUID;

interface UsersRepositoryInterface
{
    public function savePerson(Person $person): void;

    public function updatePersonInfo(array $personNewProps): void;

    public function deletePerson(UUID $uuid): void;
    public function getPersonByUUID(UUID $uuid): Person;
    public function getByPersonName(string $personName): Person;
}