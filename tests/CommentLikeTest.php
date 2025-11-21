<?php

use PHPUnit\Framework\TestCase;
use Project\Comment;
use Project\CommentLike;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\UUID;
use ProjectTests\Helper\TestUtils;

class CommentLikeTest extends TestCase
{
    private $utils;
    public function __construct()
    {
        parent::__construct();
        $this->utils = new TestUtils();
    }
    public function testIsGetCommentReturnComment(): void
    {
        $commentLike = new CommentLike(
            UUID::random(),
            $this->utils->getSomePerson(),
            new Comment(
                UUID::random(),
                $this->utils->getSomePerson(),
                new Post(
                    UUID::random(),
                    $this->utils->getSomePerson(),
                    'Post Title',
                    'Post text'
                ),
                'Comment text'
            )
        );

        $comment = $commentLike->getComment();
        $this->assertInstanceOf(Comment::class, $comment);
    }
}