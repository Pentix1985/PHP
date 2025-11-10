<?php

namespace Project\Repositories;

use Project\PostLike;
use Project\UUID;

interface LikesPostRepositoryInterface
{
    public function savePostLike(PostLike $like): void;

    public function getPostLikesByPostUuid(UUID $postUUID): array;

    public function deletePostLikeByPostUuid(UUID $postUUID): void;
}