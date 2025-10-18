<?php

namespace Project\Repositories;

use PDO;
use Project\Comment;
use Project\Exceptions\CommentNotFoundException;
use Project\Exceptions\InvalidArgumentException;
use Project\UUID;

class SqliteCommentsRepository implements CommentsRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    /**
     * @throws CommentNotFoundException
     * @throws InvalidArgumentException
     */
    public function getCommentByUUID(UUID $uuid): Comment
    {
        $statement = $this->connection->prepare(
            'SELECT * FROM comments WHERE comment_uuid = :uuid'
        );

        $statement->execute([
            ':uuid' => (string)$uuid,
        ]);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        if ($result === false) {
            throw new CommentNotFoundException(
                message: "Comment not found: $uuid",
            );
        }

        return new Comment(
            new UUID($result['comment_uuid']),
            new UUID($result['comment_author_uuid']),
            new UUID($result['post_uuid']),
            $result['comment_text'],
        );
    }

    public function saveComment(Comment $comment): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO 
                        comments (comment_uuid, post_uuid, comment_author_uuid, comment_text)
                    VALUES 
                        (:comment_uuid, :post_uuid, :comment_author_uuid, :comment_text)'
        );

        $statement->execute([
            ':comment_uuid' => $comment->getCommentUUID(),
            ':post_uuid' => $comment->getPostUUID(),
            ':comment_author_uuid' => $comment->getCommentAuthorUUID(),
            ':comment_text' => $comment->getText(),
        ]);
    }
}