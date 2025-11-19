<?php

namespace Project\Http\Actions\Comment;

use Project\Comment;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\AuthenticationInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class CreateComment implements ActionsInterface
{
    public function __construct(
        private CommentsRepositoryInterface $commentsRepository,
        private PostsRepositoryInterface    $postsRepository,
        private AuthenticationInterface     $identification,
        private LoggerInterface             $logger
    ){}
    public function handle(Request $request): Response
    {
        $author = $this->identification->user($request);

        try {
            $postUUID = new UUID($request->jsonBodyField('post_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $post = $this->postsRepository->getPostByUUID($postUUID);
        } catch (PostNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $commentText = $request->jsonBodyField('comment_text');
        } catch (\JsonException | HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $newCommentUuid = UUID::random();

        try {
            $comment = new Comment(
                $newCommentUuid,
                $author,
                $post,
                $commentText
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->commentsRepository->saveComment($comment);

        $this->logger->info("Comment created: $newCommentUuid");

        return new SuccessfulResponse([
            'uuid' => (string)$newCommentUuid,
        ]);
    }
}