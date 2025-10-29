<?php

namespace ProjectTests\Actions;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;
use Project\Http\Actions\Post\CreatePost;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\SuccessfulResponse;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\SqlitePostsRepository;
use Project\Repositories\SqliteUsersRepository;
use Project\UUID;

class CreatePostTest extends TestCase
{
    private function postsRepository(): PostsRepositoryInterface
    {
        return new class implements PostsRepositoryInterface
        {
            private bool $called = false;
            public function getPostByUUID(UUID $uuid): Post
            {
                // TODO: Implement getPostByUUID() method.
            }

            public function savePost(Post $post): void
            {
                $this->called = true;
            }
        };
    }
    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testIsCreatePostReturnSuccessResponse(): void
    {
        $request = new Request(
            [],
            [],
            '{
                "author_uuid": "f47515cf-fab4-43d2-aede-94d0ef8294b8",
                "post_text": "some text",
                "post_title": "some title"
            }'
        );

        $userRepositoryStub = $this->createStub(SqliteUsersRepository::class);

        $person = new Person(
            new UUID ("f47515cf-fab4-43d2-aede-94d0ef8294b8"),
            "Person_nik",
            new Name(
                "Petr",
                "Mihailovich"
            )
        );

        $userRepositoryStub->method('getPersonByUUID')->willReturn($person);

        $action = new CreatePost($this->postsRepository(), $userRepositoryStub);

        $response = $action->handle($request);

        $this->assertInstanceOf(SuccessfulResponse::class, $response);

        $this->setOutputCallback(function ($data){
            $dataDecode = json_decode(
                $data,
                associative: true,
                flags: JSON_THROW_ON_ERROR
            );

            $dataDecode['data']['uuid'] = "f47515cf-fab4-43d2-aede-94d0ef8294b8";
            return json_encode(
                $dataDecode,
                JSON_THROW_ON_ERROR
            );
        });

        $this->expectOutputString(
            '{"success":true,"data":{"uuid":"f47515cf-fab4-43d2-aede-94d0ef8294b8"}}'
        );

        $response->send();
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testIsReturnErrorResponseIfIncorrectUUID(): void
    {
        $request = new Request(
            [],
            [],
            '{
                "author_uuid": "f47515cf-fab4-43d2--94d0ef8294b8",
                "post_text": "some text",
                "post_title": "some title"
            }'
        );

        $userRepositoryStub = $this->createStub(SqliteUsersRepository::class);

        $action = new CreatePost($this->postsRepository(), $userRepositoryStub);

        $response = $action->handle($request);

        $this->assertInstanceOf(ErrorResponse::class, $response);
        $this->expectOutputString(
            '{"success":false,"reason":"Malformed UUID: f47515cf-fab4-43d2--94d0ef8294b8"}'
        );

        $response->send();
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testIsReturnErrorResponseIfUserNotFound(): void
    {
        $request = new Request(
            [],
            [],
            '{
                "author_uuid": "f47515cf-fab4-43d2-aede-94d0ef8294b8",
                "post_text": "some text",
                "post_title": "some title"
            }'
        );

        $connectionStub = $this->createStub(PDO::class);
        $statementStub = $this->createStub(PDOStatement::class);
        $statementStub->method('fetch')->willReturn(false);
        $connectionStub->method('prepare')->willReturn($statementStub);

        $userRepositoryStub = new SqliteUsersRepository($connectionStub);

        $action = new CreatePost($this->postsRepository(), $userRepositoryStub);
        $response = $action->handle($request);

        $this->assertInstanceOf(ErrorResponse::class, $response);

        $this->expectOutputString(
            '{"success":false,"reason":"Cannot get user: f47515cf-fab4-43d2-aede-94d0ef8294b8"}'
        );

        $response->send();
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testIsReturnErrorResponseIfNotAllParams(): void
    {
        $request = new Request(
            [],
            [],
            '{
                "author_uuid": "f47515cf-fab4-43d2-aede-94d0ef8294b8",
                "post_title": "some title"
            }'
        );

        $userRepositoryStub = $this->createStub(SqliteUsersRepository::class);

        $person = new Person(
            new UUID ("f47515cf-fab4-43d2-aede-94d0ef8294b8"),
            "Person_nik",
            new Name(
                "Petr",
                "Mihailovich"
            )
        );

        $userRepositoryStub->method('getPersonByUUID')->willReturn($person);

        $action = new CreatePost($this->postsRepository(), $userRepositoryStub);

        $response = $action->handle($request);

        $this->assertInstanceOf(ErrorResponse::class, $response);
        $this->expectOutputString(
            '{"success":false,"reason":"No such field: post_text"}'
        );

        $response->send();
    }
}