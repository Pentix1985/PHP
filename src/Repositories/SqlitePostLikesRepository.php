<?php

namespace Project\Repositories;

use PDO;
use Project\Like;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\PostLike;
use Project\UUID;

class SqlitePostLikesRepository implements LikesPostRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    public function savePostLike(PostLike $like): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO 
                        likes_post (like_uuid, post_uuid, author_uuid) 
                    VALUES 
                        (:like_uuid, :post_uuid, :author_uuid)"
        );

        $statement->execute([
           ':like_uuid' => $like->getLikeUUID(),
           ':post_uuid' => $like->getPost()->getPostUUIDString(),
           ':author_uuid' => $like->getLikePerson()->getUUIDString()
        ]);
    }

    public function getPostLikesByPostUuid(UUID $postUUID): array
    {
        $statement = $this->connection->prepare(
            "SELECT 
                    likes_post.like_uuid as like_uuid,
                    likes_post.post_uuid as liked_post_uuid,
                    likes_post.author_uuid as liked_author_uuid,
                    liked_users.username as liked_username,
                    liked_users.first_name as liked_first_name,
                    liked_users.last_name as liked_last_name,
                    posts.post_title as post_title,
                    posts.post_text as post_text,
                    post_user.uuid as post_user_uuid,
                    post_user.username as post_username,
                    post_user.first_name as post_user_first_name,
                    post_user.last_name as post_user_last_name
                    FROM likes_post
                    JOIN posts
                    ON posts.post_uuid = likes_post.post_uuid
                    JOIN users as liked_users
                    ON liked_users.uuid = likes_post.author_uuid
                    JOIN users as post_user
                    ON post_user.uuid = posts.post_author_uuid
                    WHERE likes_post.post_uuid = :uuid"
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

        return array_map(fn($value) => new PostLike(
            new UUID($value['like_uuid']),
            new Person(
                new UUID($value['liked_author_uuid']),
                $value['liked_username'],
                new Name(
                    $value['liked_first_name'],
                    $value['liked_last_name']
                )
            ),
            new Post(
                new UUID($value['liked_post_uuid']),
                new Person(
                    new UUID($value['post_user_uuid']),
                    $value['post_username'],
                    new Name(
                        $value['post_user_first_name'],
                        $value['post_user_last_name']
                    )
                ),
                $value['post_title'],
                $value['post_text']
            ),
        ), $result);
    }

    public function deletePostLikeByPostUuid(UUID $postUUID): void
    {
        $statement = $this->connection->prepare(
            "DELETE FROM likes_post WHERE `post_uuid` = :uuid"
        );

        $statement->execute([
            ':uuid' => (string)$postUUID,
        ]);
    }

}