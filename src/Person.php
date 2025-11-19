<?php

namespace Project;

class Person
{
    public function __construct(
        private UUID  $uuid,
        private string $personName,
        private string $hashedPassword,
        private Name $name
    ){}

    public function getPersonName(): string {
        return $this->personName;
    }

    public function getHashedPassword(): string
    {
        return $this->hashedPassword;
    }

    private static function hash(string $password, UUID $uuid): string
    {
        return hash('sha256', $uuid . $password);
    }

    public function checkPassword(string $password): bool
    {
        return $this->hashedPassword === self::hash($password, $this->uuid);
    }

    public static function createFrom(
        string $username,
        string $password,
        Name $name
    ): self
    {
        $uuid = UUID::random();
        return new self(
            $uuid,
            $username,
            self::hash($password, $uuid),
            $name
        );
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