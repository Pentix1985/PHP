<?php

namespace Project\Http\Actions\Post;

use Project\Exceptions\HttpException;
use Project\Exceptions\PostNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\PostsRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class FindPostByUuid implements ActionsInterface
{
    public function __construct(
        private PostsRepositoryInterface $postsRepository,
        private LoggerInterface $logger
    ){}

    public function handle(Request $request): Response
    {
        try {
            $postUUID = $request->query('post_uuid');
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $post = $this->postsRepository->getPostByUUID(new UUID($postUUID));
        } catch (PostNotFoundException $e) {
            $this->logger->warning('Post not found', ['post_uuid' => $postUUID]);
            return new ErrorResponse($e->getMessage());
        }

        return new SuccessfulResponse([
            'post_uuid' => $post->getPostUUIDString(),
            'author_name' => $post->getPostPerson()->getPersonName(),
            'author_first_name' => $post->getPostPerson()->getFullName()->getFirstName(),
            'author_last_name' => $post->getPostPerson()->getFullName()->getLastName(),
            'post_title' => $post->getTitle(),
            'post_text' => $post->getText(),
        ]);
    }
}