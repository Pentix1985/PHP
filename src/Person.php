<?php

namespace Project;

class Person
{
    public function __construct(
        private UUID  $uuid,
        private string $personName,
        private Name $name
    ){}

    public function getPersonName(): string {
        return $this->personName;
    }

    public function getUUID(): UUID {
        return $this->uuid;
    }

    public function getUUIDString(): string {
        return (string)$this->uuid;
    }

    public function getFullName(): Name {
        return $this->name;
    }

    public function __toString() {
        return $this->getFullName()->getFullName();
    }
}