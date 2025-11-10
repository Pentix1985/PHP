<?php

use PHPUnit\Framework\TestCase;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\PostLike;
use Project\UUID;

class PostLikeTest extends TestCase
{
    public function testIsGetPostReturnPost()
    {
        $postLike = new PostLike(
            UUID::random(),
            new Person(
                UUID::random(),
                'SomeUserName',
                new Name(
                    'FirstName',
                    'LastName'
                )
            ),
            new Post(
                UUID::random(),
                new Person(
                    UUID::random(),
                    'SomePostUserName',
                    new Name(
                        'FirstNamePost',
                        'LastNamePost'
                    )
                ),
                'Post title',
                'Post content'
            )
        );

        $post = $postLike->getPost();

        $this->assertInstanceOf(Post::class, $post);
    }
}