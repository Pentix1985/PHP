<?php

namespace Project\Repositories;

use PDO;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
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
     * @throws UserNotFoundException
     */
    public function getPostByUUID(UUID $uuid): Post {
        $statement = $this->connection->prepare(
            'SELECT * 
                    FROM posts 
                    JOIN users ON users.uuid = posts.post_author_uuid
                    WHERE post_uuid = :uuid'
        );

        $statement->execute([
            ':uuid' => (string)$uuid,
        ]);

        return $this->getPost($statement, $uuid);
    }

    /**
     * @throws InvalidArgumentException
     * @throws PostNotFoundException
     * @throws UserNotFoundException
     */
    private function getPost(\PDOStatement $statement, string $postUuId): Post
    {
        $result = $statement->fetch(PDO::FETCH_ASSOC);

        if ($result === false) {
            throw new PostNotFoundException(
                message: "Post not found: $postUuId",
            );
        }

        return new Post(
            new UUID($result['post_uuid']),
            new Person(
                new UUID($result['post_author_uuid']),
                $result['username'],
                new Name(
                    $result['first_name'],
                    $result['last_name'],
                )
            ),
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
            ':post_author_uuid' =>  $post->getPostPerson()->getUUID(),
            ':post_title' =>  $post->getTitle(),
            ':post_text' =>  $post->getText()
        ]);
    }

    public function deletePostByUUID(UUID $postUUID): void
    {
        $statement = $this->connection->prepare(
            'DELETE FROM 
                        posts
                    WHERE post_uuid = :post_uuid'
        );

        $statement->execute([
            ':post_uuid' => (string)$postUUID,
        ]);
    }
}