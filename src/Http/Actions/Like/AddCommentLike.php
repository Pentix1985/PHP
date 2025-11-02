<?php

namespace Project\Http\Actions\Like;

use Project\Exceptions\CommentNotFoundException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Like;
use Project\Repositories\LikesCommentRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class AddCommentLike implements ActionsInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository,
        private LikesCommentRepositoryInterface $likesRepository
    ){}
    public function handle(Request $request): Response
    {
        try {
            $authorUuid = new UUID($request->jsonBodyField('author_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->usersRepository->getPersonByUUID($authorUuid);
        } catch (UserNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $commentUuid = new UUID($request->jsonBodyField('comment_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $likesByCommentUUID = $this->likesRepository->getLikesByCommentUuid($commentUuid);
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $isPersonAlreadyLikeComment = $this->findPersonLikeAtComment($likesByCommentUUID, $authorUuid);

        if ($isPersonAlreadyLikeComment) {
            return new ErrorResponse("Comment already liked");
        }

        try {
            $this->likesRepository->getLikesByCommentUuid($commentUuid);
        } catch (CommentNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $newLikeUuid = UUID::random();

        try {
            $like = new Like(
                $newLikeUuid,
                null,
                $commentUuid,
                $authorUuid
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->likesRepository->saveLike($like);

        return new SuccessfulResponse([
            'uuid' => (string)$newLikeUuid,
        ]);
    }

    private function findPersonLikeAtComment(array $likesByCommentUUID, UUID $authorUuid): bool {
        $isCommentLikedByPerson = false;
        foreach ($likesByCommentUUID as $like) {
            if ((string)$like->getLikeAuthorUUID() === (string)$authorUuid) {
                $isCommentLikedByPerson = true;
                break;
            }
        }

        return $isCommentLikedByPerson;
    }
}