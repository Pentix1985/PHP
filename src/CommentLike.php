<?php

namespace Project;
use Project\Like;

class CommentLike extends Like
{
    public function __construct(
        private UUID $likeUUID,
        private Person $likeAuthor,
        private Comment $comment,
    ){
        parent::__construct($likeUUID, $likeAuthor);
    }

    public function getComment(): Comment
    {
        return $this->comment;
    }
}