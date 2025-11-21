<?php

use PHPUnit\Framework\TestCase;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\PostLike;
use Project\UUID;
use ProjectTests\Helper\TestUtils;

class PostLikeTest extends TestCase
{
    private $utils;

    public function __construct()
    {
        parent::__construct();
        $this->utils = new TestUtils();
    }
    public function testIsGetPostReturnPost()
    {
        $postLike = new PostLike(
            UUID::random(),
            $this->utils->getSomePerson(),
            new Post(
                UUID::random(),
                $this->utils->getSomePerson(),
                'Post title',
                'Post content'
            )
        );

        $post = $postLike->getPost();

        $this->assertInstanceOf(Post::class, $post);
    }
}