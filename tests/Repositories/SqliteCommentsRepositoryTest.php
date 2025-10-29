<?php

namespace ProjectTests\Repositories;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;
use Project\Comment;
use Project\Exceptions\CommentNotFoundException;
use Project\Repositories\SqliteCommentsRepository;
use Project\UUID;

class SqliteCommentsRepositoryTest extends TestCase
{
    public function testIsGetCommentByUUID(): void
    {
        $connectionStub = $this->createStub(PDO::class);
        $statementStub = $this->createStub(PDOStatement::class);

        $date = [
            'comment_uuid' => UUID::random(),
            'comment_author_uuid' => UUID::random(),
            'post_uuid' => UUID::random(),
            'comment_text' => 'COMMENT_TEXT_FOR_TEST'
        ];

        $statementStub->method('fetch')->willReturn($date);
        $connectionStub->method('prepare')->willReturn($statementStub);

        $sqliteCommentsRepository = new SqliteCommentsRepository($connectionStub);

        $result = $sqliteCommentsRepository->getCommentByUUID(UUID::random());

        $this->assertInstanceOf(Comment::class, $result);
    }

    public function testIsCommentSaving(): void
    {
        $connectionStub = $this->createStub(\PDO::class);
        $statementMock = $this->createMock(\PDOStatement::class);

        $statementMock
            ->expects($this->once())
            ->method('execute')
            ->with([
                ':comment_uuid' => 'fd55656f-7c7e-4716-b9c3-08bd6b945ad9',
                ':post_uuid' => 'f47515cf-fab4-43d2-aede-94d0ef8294b8',
                ':comment_author_uuid' => '263a429e-dc67-4957-97c6-7d43c1a14d21',
                ':comment_text' => 'COMMENT_TEXT_FOR_TEST'
            ]);

        $connectionStub->method('prepare')->willReturn(
            $statementMock
        );

        $repository = new SqliteCommentsRepository($connectionStub);

        $repository->saveComment(
            new Comment(
                new UUID('fd55656f-7c7e-4716-b9c3-08bd6b945ad9'),
                new UUID('263a429e-dc67-4957-97c6-7d43c1a14d21'),
                new UUID ('f47515cf-fab4-43d2-aede-94d0ef8294b8'),
                'COMMENT_TEXT_FOR_TEST'
            )
        );
    }
    public function testIsThrowAnExceptionIfCommentNotFound(): void
    {
        $connectionStub = $this->createStub(\PDO::class);
        $statementStub = $this->createStub(\PDOStatement::class);
        $statementStub->method('fetch')->willReturn(false);
        $connectionStub->method('prepare')->willReturn(
            $statementStub
        );

        $repository = new SqliteCommentsRepository($connectionStub);
        $uuid = UUID::random();
        $this->expectException(CommentNotFoundException::class);
        $this->expectExceptionMessage("Comment not found: $uuid");

        $repository->getCommentByUUID($uuid);
    }
}