<?php

namespace Project\Http\Actions\Comment;

use Project\Exceptions\CommentNotFoundException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\CommentsRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class FindCommentByUuid implements ActionsInterface
{
    public function __construct(
        private CommentsRepositoryInterface $commentsRepository,
        private LoggerInterface $logger
    ){}
    public function handle(Request $request): Response
    {
        try {
            $commentUUID = $request->query('comment_uuid');
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $comment = $this->commentsRepository->getCommentByUUID(new UUID($commentUUID));
        } catch (CommentNotFoundException | InvalidArgumentException $e) {
            $this->logger->warning('Comment not found', ['comment_uuid' => $commentUUID]);
            return new ErrorResponse($e->getMessage());
        }

        return new SuccessfulResponse([
            'comment_uuid' => $comment->getCommentUUIDString(),
            'comment_text' => $comment->getText(),
            'post_uuid' => $comment->getPost()->getPostUUIDString(),
            'post_title' => $comment->getPost()->getTitle(),
            'post_author_uuid' => $comment->getPost()->getPostPerson()->getUUIDString(),
            'post_author_username' => $comment->getPost()->getPostPerson()->getPersonName(),
            'post_author_first_name' => $comment->getPost()->getPostPerson()->getFullName()->getFirstName(),
            'post_author_last_name' => $comment->getPost()->getPostPerson()->getFullName()->getLastName(),
            'author_uuid' => $comment->getPerson()->getUUIDString(),
            'author_name' => $comment->getPerson()->getPersonName(),
            'author_first_name' => $comment->getPerson()->getFullName()->getFirstName(),
            'author_last_name' => $comment->getPerson()->getFullName()->getLastName(),
        ]);
    }
}