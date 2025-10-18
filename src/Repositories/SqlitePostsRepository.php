<?php

namespace Project\Repositories;

use PDO;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\UUID;
use Project\Post;

class SqlitePostsRepository implements PostsRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    /**
     * @throws PostNotFoundException
     * @throws InvalidArgumentException
     */
    public function getPostByUUID(UUID $uuid): Post {
        $statement = $this->connection->prepare(
            'SELECT * FROM posts WHERE post_uuid = :uuid'
        );

        $statement->execute([
            ':uuid' => (string)$uuid,
        ]);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        if ($result === false) {
            throw new PostNotFoundException(
               message: "Post not found: $uuid",
            );
        }

        return new Post(
            new UUID($result['post_uuid']),
            new UUID($result['post_author_uuid']),
            $result['post_title'],
            $result['post_text']
        );
    }

    public function savePost(Post $post): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO 
                        posts (post_uuid, post_author_uuid, post_title, post_text)
                    VALUES 
                        (:post_uuid, :post_author_uuid, :post_title, :post_text)'
        );

        $statement->execute([
            ':post_uuid' => $post->getPostUUID(),
            ':post_author_uuid' =>  $post->getPostAuthorUUID(),
            ':post_title' =>  $post->getTitle(),
            ':post_text' =>  $post->getText()
        ]);
    }
}