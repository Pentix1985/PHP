<?php

namespace Project\Repositories;

use PDO;
use Project\Like;
use Project\UUID;

class SqliteCommentLikesRepository implements LikesCommentRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    public function saveLike(Like $like): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO 
                        likes_comment (like_uuid, comment_uuid, author_uuid) 
                    VALUES 
                        (:like_uuid, :comment_uuid, :author_uuid)"
        );

        $statement->execute([
            ':like_uuid' => $like->getLikeUUID(),
            ':comment_uuid' => $like->getCommentUUID(),
            ':author_uuid' => $like->getLikeAuthorUUID()
        ]);
    }

    public function getLikesByCommentUuid(UUID $commentUUID): array
    {
        $statement = $this->connection->prepare(
            "SELECT * FROM likes_comment WHERE `comment_uuid` = :uuid"
        );

        $statement->execute([
            ':uuid' => (string)$commentUUID,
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
            null,
            new UUID($value['comment_uuid']),
            new UUID($value['author_uuid']),
        ), $result);
    }
}