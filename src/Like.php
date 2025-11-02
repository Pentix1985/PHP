<?php

namespace Project;

class Like
{
    public function __construct(
        private UUID $likeUUID,
        private ?UUID $postUUID = null,
        private ?UUID $commentUUID = null,
        private UUID $likeAuthorUUID
    ){}

    public function getLikeUUID(): UUID
    {
        return $this->likeUUID;
    }

    public function getPostUUID(): UUID
    {
        return $this->postUUID;
    }

    public function getCommentUUID(): UUID
    {
        return $this->commentUUID;
    }

    public function getLikeAuthorUUID(): UUID
    {
        return $this->likeAuthorUUID;
    }
}