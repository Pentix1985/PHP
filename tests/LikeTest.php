<?php

use PHPUnit\Framework\TestCase;
use Project\Person;
use Project\UUID;
use ProjectTests\Helper\TestUtils;

class LikeTest extends TestCase
{
    private $utils;

    public function __construct()
    {
        parent::__construct();
        $this->utils = new TestUtils();
    }
    public function testIsGetLikeUUIDReturnUUID(): void
    {
        $like = $this->utils->getSomeLike();

        $likeUUID = $like->getLikeUUID();

        $this->assertInstanceOf(UUID::class, $likeUUID);
    }

    public function testIsGetLikePersonReturnPerson(): void
    {
        $like = $this->utils->getSomeLike();

        $likePerson = $like->getLikePerson();

        $this->assertInstanceOf(Person::class, $likePerson);
    }
}