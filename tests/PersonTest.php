<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Name;
use Project\Person;
use Project\UUID;

class PersonTest extends TestCase
{
    public function testIsPersonGetPersonNameReturnPersonName(): void
    {
        $person = new Person(
            UUID::random(),
            'Person MEGANAME',
            new Name(
                'Ivan',
                'Petrov'
            )
        );
        $result = $person->getPersonName();

        $this->assertSame($result, 'Person MEGANAME');
    }

    public function testIsPersonReturnUUIDString(): void
    {
        $uuidString = UUID::random();
        $person = new Person(
            $uuidString,
            'Person MEGANAME',
            new Name(
                'Ivan',
                'Petrov'
            )
        );

        $result = $person->getUUIDString();

        $this->assertSame($result, (string) $uuidString);
    }

    public function testIsPersonGetGetUUIDReturnUUID(): void
    {
        $uuid = UUID::random();
        $person = new Person(
            $uuid,
            'Person MEGANAME',
            new Name(
                'Ivan',
                'Petrov'
            )
        );

        $result = $person->getUUID();
        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($result, $uuid);
    }

    public function testIsPersonGetFullNameReturnName(): void
    {
        $person = new Person(
            UUID::random(),
            'Person MEGANAME',
            new Name(
                'Ivan',
                'Petrov'
            )
        );

        $result = $person->getFullName();
        $this->assertInstanceOf(Name::class, $result);
    }

    public function testIsPersonToStringReturnFullName(): void
    {
        $person = new Person(
            UUID::random(),
            'Person MEGANAME',
            new Name(
                'Ivan',
                'Petrov'
            )
        );

        $result = $person->__toString();

        $this->assertSame($result, 'Ivan Petrov');
    }
}