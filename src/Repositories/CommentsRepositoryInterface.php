<?php

namespace Project\Repositories;

use Project\Comment;
use Project\UUID;

interface CommentsRepositoryInterface
{
    public function getCommentByUUID(UUID $uuid): Comment;
    public function saveComment(Comment $comment): void;
}