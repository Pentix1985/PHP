<?php

namespace Project\Http\Actions\Like;

use Project\CommentLike;
use Project\Exceptions\CommentNotFoundException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\AuthenticationInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\LikesCommentRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class AddCommentLike implements ActionsInterface
{
    public function __construct(
        private CommentsRepositoryInterface     $commentsRepository,
        private LikesCommentRepositoryInterface $likesRepository,
        private AuthenticationInterface         $identification,
        private LoggerInterface                 $logger
    ){}
    public function handle(Request $request): Response
    {
        try {
            $person = $this->identification->user($request);
            $commentUuid = new UUID($request->jsonBodyField('comment_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $comment = $this->commentsRepository->getCommentByUUID($commentUuid);
        } catch (CommentNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $likesCommentByCommentUUID = $this->likesRepository->getLikesByCommentUuid($commentUuid);
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $isPersonAlreadyLikeComment = $this->findPersonLikeAtComment($likesCommentByCommentUUID, $person->getUUID());

        if ($isPersonAlreadyLikeComment) {
            return new ErrorResponse("Comment already liked");
        }

        $newLikeUuid = UUID::random();

        try {
            $like = new CommentLike(
                $newLikeUuid,
                $person,
                $comment
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->likesRepository->saveLike($like);

        $this->logger->info("Comment like created: $newLikeUuid");

        return new SuccessfulResponse([
            'uuid' => (string)$newLikeUuid,
        ]);
    }

    private function findPersonLikeAtComment(array $likesByCommentUUID, UUID $authorUuid): bool {
        $isCommentLikedByPerson = false;
        foreach ($likesByCommentUUID as $like) {
            if ($like->getLikePerson()->getUUIDString() === (string)$authorUuid) {
                $isCommentLikedByPerson = true;
                break;
            }
        }

        return $isCommentLikedByPerson;
    }
}