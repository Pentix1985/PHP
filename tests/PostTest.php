<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Post;
use Project\UUID;

class PostTest extends TestCase
{
    public function testIsPostToStringReturnCorrectString(): void
    {
        $post = new Post(
            UUID::random(),
            UUID::random(),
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
            $authorUUID,
            'TitlePost',
            'PostText'
        );

        $result = $post->getPostAuthorUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($authorUUID, $result);
    }

    public function testIsGetPostUUIDReturnUUID(): void
    {
        $postUUID = UUID::random();
        $post = new Post(
            $postUUID,
            UUID::random(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getPostUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($postUUID, $result);
    }

    public function testIsGetTitleReturnPostTtitle(): void
    {
        $post = new Post(
            UUID::random(),
            UUID::random(),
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
            UUID::random(),
            'TitlePost',
            'PostText'
        );

        $result = $post->getText();

        $this->assertSame('PostText', $result);
    }
}