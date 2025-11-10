<?php

namespace Project\Repositories;

use Project\CommentLike;
use Project\UUID;

interface LikesCommentRepositoryInterface
{
    public function saveLike(CommentLike $like): void;

    public function getLikesByCommentUuid(UUID $commentUUID): array;
}