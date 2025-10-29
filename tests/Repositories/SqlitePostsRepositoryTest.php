<?php

namespace ProjectTests\Repositories;

use PHPUnit\Framework\TestCase;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Post;
use Project\Repositories\SqlitePostsRepository;
use Project\UUID;

class SqlitePostsRepositoryTest extends TestCase
{
    /**
     * @throws InvalidArgumentException
     */
    public function testIsThrowsAnExceptionWhenPersonNotFound(): void
    {
        $connectionStub = $this->createStub(\PDO::class);
        $statementStub = $this->createStub(\PDOStatement::class);
        $statementStub->method('fetch')->willReturn(false);
        $connectionStub->method('prepare')->willReturn(
            $statementStub
        );

        $repository = new SqlitePostsRepository($connectionStub);
        $uuid = UUID::random();
        $this->expectException(PostNotFoundException::class);
        $this->expectExceptionMessage("Post not found: $uuid");

        $repository->getPostByUUID($uuid);
    }

    public function testIsReturnsPost(): void
    {
        $connectionStub = $this->createStub(\PDO::class);
        $statementStub = $this->createStub(\PDOStatement::class);

        $data = [
            'post_uuid' => UUID::random(),
            'post_author_uuid' => UUID::random(),
            'post_title' => 'Post title',
            'post_text' => 'Post text'
        ];

        $statementStub->method('fetch')->willReturn($data);
        $connectionStub->method('prepare')->willReturn(
            $statementStub
        );

        $repository = new SqlitePostsRepository($connectionStub);
        $result = $repository->getPostByUUID(UUID::random());

        $this->assertInstanceOf(Post::class, $result);
    }

    public function testIsPostSaving(): void
    {
        $connectionStub = $this->createStub(\PDO::class);
        $statementMock = $this->createMock(\PDOStatement::class);

        $statementMock
            ->expects($this->once())
            ->method('execute')
            ->with([
                ':post_uuid' => '263a429e-dc67-4957-97c6-7d43c1a14d21',
                ':post_author_uuid' => 'a74f1535-a451-454b-809a-1e6705e77841',
                ':post_title' => 'Post title',
                ':post_text' => 'Post text'
            ]);

        $connectionStub->method('prepare')->willReturn(
            $statementMock
        );

        $repository = new SqlitePostsRepository($connectionStub);

        $repository->savePost(
            new Post(
                new UUID('263a429e-dc67-4957-97c6-7d43c1a14d21'),
                new UUID('a74f1535-a451-454b-809a-1e6705e77841'),
                'Post title',
                'Post text'
            )
        );
    }
}