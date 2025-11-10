<?php

use PHPUnit\Framework\TestCase;
use Project\Person;
use Project\UUID;

class LikeTest extends TestCase
{
    public function testIsGetLikeUUIDReturnUUID(): void
    {
        $like = getSomeLike();

        $likeUUID = $like->getLikeUUID();

        $this->assertInstanceOf(UUID::class, $likeUUID);
    }

    public function testIsGetLikePersonReturnPerson(): void
    {
        $like = getSomeLike();

        $likePerson = $like->getLikePerson();

        $this->assertInstanceOf(Person::class, $likePerson);
    }
}