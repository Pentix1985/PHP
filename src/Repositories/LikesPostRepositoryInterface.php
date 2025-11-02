<?php

namespace Project\Repositories;

use Project\Like;
use Project\UUID;

interface LikesPostRepositoryInterface
{
    public function saveLike(Like $like): void;

    public function getLikesByPostUuid(UUID $postUUID): array;

    public function deleteLikeByPostUuid(UUID $postUUID): void;
}