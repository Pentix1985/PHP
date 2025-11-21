<?php

namespace ProjectTests;

use PHPUnit\Framework\TestCase;
use Project\Comment;
use Project\Person;
use Project\Post;
use Project\UUID;
use ProjectTests\Helper\TestUtils;

class CommentTest extends TestCase
{
    private $utils;

    public function __construct()
    {
        parent::__construct();
        $this->utils = new TestUtils();
    }

    public function testIsToStringReturnCorrectString(): void
    {
        $commentText = $this->utils->getDefaultGenerators()->text();

        $comment = new Comment(
            UUID::random(),
            $this->utils->getSomePerson(),
            $this->utils->getSomePost(),
            $commentText
        );

        $this->assertSame("Comment text: $commentText", $comment->__toString());
    }

    public function testIsGetCommentUUIDReturnUUID(): void
    {
        $commentUUID = UUID::random();
        $comment = new Comment(
            $commentUUID,
            $this->utils->getSomePerson(),
            $this->utils->getSomePost(),
            $this->utils->getDefaultGenerators()->text()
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
            new Person(
                $authorUUID,
                hash('sha256', (string)UUID::random() . 'some_password'),
                'User nickname',
                $this->utils->getSomeName()

            ),
            $this->utils->getSomePost(),
            'CommentText'
        );

        $result = $comment->getPerson()->getUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($authorUUID, $result);
    }

    public function testIsGetPostUUIDReturnUUID(): void
    {
        $postUUID = UUID::random();
        $comment = new Comment(
            UUID::random(),
            $this->utils->getSomePerson(),
            new Post(
                $postUUID,
                $this->utils->getSomePerson(),
                'Post title',
                'Post text'
            ),
            'CommentText'
        );

        $result = $comment->getPost()->getPostUUID();

        $this->assertInstanceOf(UUID::class, $result);
        $this->assertSame($postUUID, $result);
    }

    public function testIsGetTextReturnCommentText(): void
    {
        $comment = new Comment(
            UUID::random(),
            $this->utils->getSomePerson(),
            $this->utils->getSomePost(),
            'CommentText'
        );

        $result = $comment->getText();

        $this->assertSame('CommentText', $result);
    }
    public function testIsGetCommentUUIDStringReturnCorrectString(): void
    {
        $commentUUID = UUID::random();

        $comment = new Comment(
            $commentUUID,
            $this->utils->getSomePerson(),
            $this->utils->getSomePost(),
            $this->utils->getDefaultGenerators()->text()
        );

        $this->assertSame((string)$commentUUID, $comment->getCommentUUIDString());
    }
}