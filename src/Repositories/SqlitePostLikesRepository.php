<?php

namespace Project\Repositories;

use PDO;
use Project\Like;
use Project\UUID;

class SqlitePostLikesRepository implements LikesPostRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    public function saveLike(Like $like): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO 
                        likes_post (like_uuid, post_uuid, author_uuid) 
                    VALUES 
                        (:like_uuid, :post_uuid, :author_uuid)"
        );

        $statement->execute([
           ':like_uuid' => $like->getLikeUUID(),
           ':post_uuid' => $like->getPostUUID(),
           ':author_uuid' => $like->getLikeAuthorUUID()
        ]);
    }

    public function getLikesByPostUuid(UUID $postUUID): array
    {
        $statement = $this->connection->prepare(
            "SELECT * FROM likes_post WHERE `post_uuid` = :uuid"
        );

        $statement->execute([
            ':uuid' => (string)$postUUID,
        ]);

        return $this->getLikes($statement);
    }

    private function getLikes(\PDOStatement $statement): array
    {
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        if ($result === false) {
            return [];
        }

        return array_map(fn($value) => new Like(
            new UUID($value['like_uuid']),
            new UUID($value['post_uuid']),
            null,
            new UUID($value['author_uuid']),
        ), $result);
    }

    public function deleteLikeByPostUuid(UUID $postUUID): void
    {
        $statement = $this->connection->prepare(
            "DELETE FROM likes_post WHERE `post_uuid` = :uuid"
        );

        $statement->execute([
            ':uuid' => (string)$postUUID,
        ]);
    }
}