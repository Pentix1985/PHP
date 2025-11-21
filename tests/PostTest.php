<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\UUID;
use ProjectTests\Helper\TestUtils;

class PostTest extends TestCase
{
    private $utils;
    public function __construct()
    {
        parent::__construct();
        $this->utils = new TestUtils();
    }

    public function testIsPostToStringReturnCorrectString(): void
    {
        $post = new Post(
            UUID::random(),
            $this->utils->getSomePerson(),
            'TitlePost',
            'PostText'
        );

        $result = $post->__toString();

        $this->assertSame('Post title: TitlePost - Post text: PostText', $result);
    }

    public function testIsGetPostAuthorUUIDReturnUUID(): void
    {
        $authorUUID = UUID::random();
        $post = new Post(
            UUID::random(),
            new Person(
                $authorUUID,
                'John Doe',
                hash('sha256', (string)UUID::random() . 'some_password'),
                new Name(
                    'Ivan',
                    'Pozdnakov'
                ),
            ),
            'TitlePost',
            'PostText'
        );

        $result = $post->getPostPerson()->getUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($authorUUID, $result);
    }

    public function testIsGetPostUUIDReturnUUID(): void
    {
        $postUUID = UUID::random();
        $post = new Post(
            $postUUID,
            $this->utils->getSomePerson(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getPostUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($postUUID, $result);
    }

    public function testIsGetPostUUIDStringReturnCorrectString(): void
    {
        $postUUID = UUID::random();
        $post = new Post(
            $postUUID,
            $this->utils->getSomePerson(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getPostUUIDString();
        $this->assertSame((string)$postUUID, $result);
    }

    public function testIsGetTitleReturnPostTitle(): void
    {
        $post = new Post(
            UUID::random(),
            $this->utils->getSomePerson(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getTitle();

        $this->assertSame('TitlePost', $result);
    }

    public function testIsGetTextReturnPostText(): void
    {
        $post = new Post(
            UUID::random(),
            $this->utils->getSomePerson(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getText();

        $this->assertSame('PostText', $result);
    }
}