<?php

namespace Project\Http\Actions\Post;

use Project\Exceptions\AuthException;
use Project\Exceptions\HttpException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\AuthenticationInterface;
use Project\Http\Auth\TokenAuthenticationInterface;
use Project\Http\Request;
use Project\Http\Response;
use Project\Post;
use Project\Repositories\PostsRepositoryInterface;
use Project\UUID;
use Project\Http\ErrorResponse;
use Project\Http\SuccessfulResponse;
use Psr\Log\LoggerInterface;

class CreatePost implements ActionsInterface
{
    public function __construct(
        private PostsRepositoryInterface $postsRepository,
        private TokenAuthenticationInterface $authentication,
        private LoggerInterface          $logger
    ){}

    public function handle(Request $request): Response
    {
        // Обрабатываем ошибки аутентификации
        // и возвращаем неудачный ответ
        // с сообщением об ошибке
        try {
            $author = $this->authentication->user($request);
        } catch (AuthException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $newPostUuid = UUID::random();

        try {
            $post = new Post(
                $newPostUuid,
                $author,
                $request -> jsonBodyField('post_title'),
                $request -> jsonBodyField('post_text')
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->postsRepository->savePost($post);

        $this->logger->info("Post created: $newPostUuid");

        return new SuccessfulResponse([
            'uuid' => (string)$newPostUuid,
        ]);
    }
}