<?php

use PHPUnit\Framework\TestCase;
use Project\Comment;
use Project\CommentLike;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\UUID;

class CommentLikeTest extends TestCase
{
    public function testIsGetCommentReturnComment(): void
    {
        $commentLike = new CommentLike(
            UUID::random(),
            new Person(
               UUID::random(),
               'SomeCommentLikeUserName',
                new Name(
                    'SomeCommentLikeUserFirstName',
                    'SomeCommentLikeUserLastName'
                )
            ),
            new Comment(
                UUID::random(),
                new Person(
                    UUID::random(),
                    'SomeCommentUserName',
                    new Name(
                        'SomeCommentUserFirstName',
                        'SomeCommentUserLastName'
                    )
                ),
                new Post(
                    UUID::random(),
                    new Person(
                        UUID::random(),
                        'SomePostUserName',
                        new Name(
                            'SomePostUserFirstName',
                            'SomePostUserLastName'
                        )
                    ),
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