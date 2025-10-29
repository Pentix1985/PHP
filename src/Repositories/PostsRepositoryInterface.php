<?php

namespace Project\Repositories;

use Project\Post;
use Project\UUID;

interface PostsRepositoryInterface
{
    public function getPostByUUID(UUID $uuid): Post;
    public function savePost(Post $post): void;
    public function deletePostByUUID(UUID $postUUID): void;
}