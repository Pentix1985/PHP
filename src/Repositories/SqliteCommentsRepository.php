<?php

namespace Project\Repositories;

use PDO;
use Project\Comment;
use Project\Exceptions\CommentNotFoundException;
use Project\Exceptions\InvalidArgumentException;
use Project\Name;
use Project\Person;
use Project\Post;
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
            'SELECT 
                        comments.comment_uuid as comment_uuid,
                        comments.comment_author_uuid as comment_author_uuid,
                        comments.post_uuid as comments_post_uuid,
                        comments.comment_text as comment_text,
                        u_comment.username as comment_user_username,
                        u_comment.first_name as comment_user_first_name,
                        u_comment.last_name as comment_user_last_name,
                        posts.post_title as post_title,
                        posts.post_text as post_text,
                        u_post.uuid as post_user_uuid,
                        u_post.first_name as post_user_first_name,
                        u_post.last_name as post_user_last_name,
                        u_post.username as post_user_username
                    FROM comments 
                      JOIN users as u_comment 
                      ON u_comment.uuid = comments.comment_author_uuid
                      JOIN posts 
                      ON posts.post_uuid = comments.post_uuid
                      JOIN users as u_post
                      ON posts.post_author_uuid = u_post.uuid
                    WHERE comment_uuid = :uuid
                    '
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
            new Person(
                new UUID($result['comment_author_uuid']),
                $result['comment_user_username'],
                new Name(
                    $result['comment_user_first_name'],
                    $result['comment_user_last_name']
                )
            ),
            new Post(
                new UUID($result['comments_post_uuid']),
                new Person(
                    new UUID($result['post_user_uuid']),
                    $result['post_user_username'],
                    new Name(
                        $result['post_user_first_name'],
                        $result['post_user_last_name']
                    )
                ),
                $result['post_title'],
                $result['post_text']
            ),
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
            ':post_uuid' => $comment->getPost()->getPostUUID(),
            ':comment_author_uuid' => $comment->getPerson()->getUUID(),
            ':comment_text' => $comment->getText(),
        ]);
    }
}