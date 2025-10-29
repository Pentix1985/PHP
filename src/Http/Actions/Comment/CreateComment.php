<?php

namespace Project\Http\Actions\Comment;

use Project\Comment;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class CreateComment implements ActionsInterface
{
    public function __construct(
        private CommentsRepositoryInterface $commentsRepository,
        private PostsRepositoryInterface $postsRepository,
        private UsersRepositoryInterface $usersRepository
    ){}
    public function handle(Request $request): Response
    {
        try {
            $commentAuthorUUID = new UUID($request->jsonBodyField('author_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->usersRepository->getPersonByUUID($commentAuthorUUID);
        } catch (UserNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $postUUID = new UUID($request->jsonBodyField('post_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->postsRepository->getPostByUUID($postUUID);
        } catch (PostNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $newCommentUuid = UUID::random();

        try {
            $comment = new Comment(
                $newCommentUuid,
                $commentAuthorUUID,
                $postUUID,
                $request->jsonBodyField('comment_text')
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->commentsRepository->saveComment($comment);

        return new SuccessfulResponse([
            'uuid' => (string)$newCommentUuid,
        ]);
    }
}