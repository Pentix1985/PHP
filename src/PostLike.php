<?php

namespace Project;
use Project\Like;

class PostLike extends Like
{
    public function __construct(
        private UUID $likeUUID,
        private Person $likeAuthor,
        private Post $post
    ){
        parent::__construct($likeUUID, $likeAuthor);
    }
    public function getPost(): Post
    {
        return $this->post;
    }
}