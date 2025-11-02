<?php

namespace Project\Http\Actions\Like;

use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Like;
use Project\Repositories\LikesPostRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class AddPostLike implements ActionsInterface
{
    public function __construct(
        private PostsRepositoryInterface $postsRepository,
        private UsersRepositoryInterface $usersRepository,
        private LikesPostRepositoryInterface $likesRepository
    ){}

    /**
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws \JsonException
     */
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
            $postUuid = new UUID($request->jsonBodyField('post_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->postsRepository->getPostByUUID($postUuid);
        } catch (PostNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $likesByPostUUID = $this->likesRepository->getLikesByPostUuid($postUuid);
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $isPersonAlreadyLikePost = $this->findPersonLikeAtPost($likesByPostUUID, $authorUuid);

        if ($isPersonAlreadyLikePost) {
            return new ErrorResponse("Post already liked");
        }

        $newLikeUuid = UUID::random();

        try {
            $like = new Like(
                $newLikeUuid,
                $postUuid,
                null,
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

    private function findPersonLikeAtPost(array $likesByPostUUID, UUID $authorUuid): bool {
        $isPostLikedByPerson = false;
        foreach ($likesByPostUUID as $like) {
            if ((string)$like->getLikeAuthorUUID() === (string)$authorUuid) {
                $isPostLikedByPerson = true;
                break;
            }
        }

        return $isPostLikedByPerson;
    }
}