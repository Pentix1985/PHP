<?php

namespace Project\Http\Actions\Like;

use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\TokenAuthenticationInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\PostLike;
use Project\Repositories\LikesPostRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class AddPostLike implements ActionsInterface
{
    public function __construct(
        private PostsRepositoryInterface     $postsRepository,
        private LikesPostRepositoryInterface $likesPostRepository,
        private TokenAuthenticationInterface $authentication,
        private LoggerInterface              $logger
    ){}

    /**
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws \JsonException
     */
    public function handle(Request $request): Response
    {
        try {
            $author = $this->authentication->user($request);
            $postUuid = new UUID($request->jsonBodyField('post_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $post = $this->postsRepository->getPostByUUID($postUuid);
        } catch (PostNotFoundException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $likesPostByPostUUID = $this->likesPostRepository->getPostLikesByPostUuid($postUuid);
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }


        $isPersonAlreadyLikePost = $this->findPersonLikeAtPosts($likesPostByPostUUID, $author->getUUID());

        if ($isPersonAlreadyLikePost) {
            return new ErrorResponse("Post already liked");
        }

        $newLikeUuid = UUID::random();

        try {
            $like = new PostLike(
                $newLikeUuid,
                $author,
                $post,
            );
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->likesPostRepository->savePostLike($like);

        $this->logger->info("Post like created: $newLikeUuid");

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