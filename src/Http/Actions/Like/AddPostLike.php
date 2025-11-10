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
use Project\PostLike;
use Project\Repositories\LikesPostRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class AddPostLike implements ActionsInterface
{
    public function __construct(
        private PostsRepositoryInterface $postsRepository,
        private UsersRepositoryInterface $usersRepository,
        private LikesPostRepositoryInterface $likesPostRepository
    ){}

    /**
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws \JsonException
     */
    public function handle(Request $request): Response
    {
        try {
            $authorUuid = new UUID($request->jsonBodyField('like_author_uuid'));
            $postUuid = new UUID($request->jsonBodyField('post_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $person = $this->usersRepository->getPersonByUUID($authorUuid);
            $post = $this->postsRepository->getPostByUUID($postUuid);
        } catch (UserNotFoundException | PostNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $likesPostByPostUUID = $this->likesPostRepository->getPostLikesByPostUuid($postUuid);
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }


        $isPersonAlreadyLikePost = $this->findPersonLikeAtPosts($likesPostByPostUUID, $authorUuid);

        if ($isPersonAlreadyLikePost) {
            return new ErrorResponse("Post already liked");
        }

        $newLikeUuid = UUID::random();

        try {
            $like = new PostLike(
                $newLikeUuid,
                $person,
                $post,
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->likesPostRepository->savePostLike($like);

        return new SuccessfulResponse([
            'uuid' => (string)$newLikeUuid,
        ]);
    }

    private function findPersonLikeAtPosts(array $likesByPostUUID, UUID $authorUuid): bool {
        $isPostLikedByPerson = false;

        foreach ($likesByPostUUID as $like) {
            if ((string)$like->getLikePerson()->getUUIDString() === (string)$authorUuid) {
                $isPostLikedByPerson = true;
                break;
            }
        }

        return $isPostLikedByPerson;
    }
}