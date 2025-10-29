<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Comment;
use Project\UUID;

class CommentTest extends TestCase
{
    public function testIsToStringReturnCorrectString(): void
    {
        $comment = new Comment(
            UUID::random(),
            UUID::random(),
            UUID::random(),
            'CommentText'
        );

        $this->assertSame('Comment text: CommentText', $comment->__toString());
    }

    public function testIsGetCommentUUIDReturnUUID(): void
    {
        $commentUUID = UUID::random();
        $comment = new Comment(
            $commentUUID,
            UUID::random(),
            UUID::random(),
            'CommentText'
        );

        $result = $comment->getCommentUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($commentUUID, $result);
    }

    public function testIsGetCommentAuthorUUIDReturnUUID(): void
    {
        $authorUUID = UUID::random();
        $comment = new Comment(
            UUID::random(),
            $authorUUID,
            UUID::random(),
            'CommentText'
        );

        $result = $comment->getCommentAuthorUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($authorUUID, $result);
    }

    public function testIsGetPostUUIDReturnUUID(): void
    {
        $postUUID = UUID::random();
        $comment = new Comment(
            UUID::random(),
            UUID::random(),
            $postUUID,
            'CommentText'
        );

        $result = $comment->getPostUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($postUUID, $result);
    }

    public function testIsGetTextReturnCommentText(): void
    {
        $comment = new Comment(
            UUID::random(),
            UUID::random(),
            UUID::random(),
            'CommentText'
        );

        $result = $comment->getText();

        $this->assertSame('CommentText', $result);
    }
}