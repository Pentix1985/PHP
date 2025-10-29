<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Exceptions\InvalidArgumentException;
use Project\UUID;

class UUIDTest extends TestCase
{
    public function testIsThrowAnExceptionWhenIncorrectUUID(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Malformed UUID: incorrect-uuid");

        new UUID('incorrect-uuid');
    }
}