<?php

namespace Project\Repositories;

use PDO;
use Project\Comment;
use Project\CommentLike;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\UUID;

class SqliteCommentLikesRepository implements LikesCommentRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    public function saveLike(CommentLike $like): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO 
                        likes_comment (like_uuid, comment_uuid, author_uuid) 
                    VALUES 
                        (:like_uuid, :comment_uuid, :author_uuid)"
        );

        $statement->execute([
            ':like_uuid' => $like->getLikeUUID(),
            ':comment_uuid' => $like->getComment()->getCommentUUIDString(),
            ':author_uuid' => $like->getLikePerson()->getUUIDString()
        ]);
    }

    public function getLikesByCommentUuid(UUID $commentUUID): array
    {
        $statement = $this->connection->prepare(
            "SELECT
                    likes_comment.comment_uuid as comment_uuid,
                    likes_comment.author_uuid as comment_like_author_uuid,
                    comment_like_person.username as comment_like_username,
                    comment_like_person.first_name as comment_like_first_name,
                    comment_like_person.last_name as comment_like_last_name,
                    comments.post_uuid as comment_post_uuid,
                    comments.comment_author_uuid as comment_author_uuid,
                    comments.comment_text as comment_text,
                    posts.post_author_uuid as post_author_uuid,
                    posts.post_title as post_title,
                    posts.post_text as post_text,
                    post_author.username as post_author_username,
                    post_author.first_name as post_author_first_name,
                    post_author.last_name as post_author_last_name,
                    comment_author.username as comment_author_username,
                    comment_author.first_name as comment_author_first_name,
                    comment_author.last_name as comment_author_last_name
                    FROM likes_comment
                    JOIN users as comment_like_person
                    ON likes_comment.author_uuid = comment_like_person.uuid
                    JOIN comments
                    ON likes_comment.comment_uuid = comments.comment_uuid
                    JOIN posts
                    ON comments.post_uuid = posts.post_uuid
                    JOIN users as comment_author
                    ON comment_author.uuid = comments.comment_author_uuid
                    JOIN users as post_author
                    ON post_author.uuid = posts.post_author_uuid
                    WHERE likes_comment.comment_uuid = :uuid"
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

        return array_map(fn($value) => new CommentLike(
            new UUID($value['comment_uuid']),
            new Person(
                new UUID($value['comment_like_author_uuid']),
                $value['comment_like_username'],
                new Name(
                    $value['comment_like_first_name'],
                    $value['comment_like_last_name']
                )
            ),
            new Comment(
                new UUID($value['comment_uuid']),
                new Person(
                    new UUID($value['comment_author_uuid']),
                    $value['comment_author_username'],
                    new Name(
                        $value['comment_author_first_name'],
                        $value['comment_author_last_name']
                    )
                ),
                new Post(
                    new UUID($value['comment_post_uuid']),
                    new Person(
                        new UUID($value['post_author_uuid']),
                        $value['post_author_username'],
                        new Name(
                            $value['post_author_first_name'],
                            $value['post_author_last_name']
                        )
                    ),
                    $value['post_title'],
                    $value['post_text'],
                ),
                $value['comment_text']
            )
        ), $result);
    }
}