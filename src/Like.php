<?php

namespace Project;

class Like
{
    public function __construct(
        private UUID $likeUUID,
        private Person $likeAuthor
    ){}

    public function getLikeUUID(): UUID
    {
        return $this->likeUUID;
    }

    public function getLikePerson(): Person
    {
        return $this->likeAuthor;
    }
}