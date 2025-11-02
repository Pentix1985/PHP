<?php

namespace Project\Repositories;

use Project\Like;
use Project\UUID;

interface LikesCommentRepositoryInterface
{
    public function saveLike(Like $like): void;

    public function getLikesByCommentUuid(UUID $commentUUID): array;
}