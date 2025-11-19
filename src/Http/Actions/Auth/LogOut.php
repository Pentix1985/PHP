<?php

namespace Project\Http\Actions\Auth;

use DateTimeImmutable;
use Project\Exceptions\AuthException;
use Project\Exceptions\AuthTokensRepositoryException;
use Project\Exceptions\HttpException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\AuthToken;
use Project\Http\Auth\BearerTokenAuthentication;
use Project\Http\Auth\PasswordAuthenticationInterface;
use Project\Http\Auth\TokenAuthenticationInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\AuthTokensRepositoryInterface;

class LogOut implements ActionsInterface
{
    private const HEADER_PREFIX = 'Bearer ';
    public function __construct(
        private AuthTokensRepositoryInterface $authTokensRepository,
        private BearerTokenAuthentication $bearerTokenAuthentication
    ){}

    /**
     * @throws AuthException
     */
    public function handle(Request $request): Response
    {
        $token = $this->bearerTokenAuthentication->getToken($request);

        try {
            $authToken = $this->authTokensRepository->get($token);
        } catch (AuthTokensRepositoryException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $authToken->setExpiredAt(new DateTimeImmutable());

        try {
            $this->authTokensRepository->save($authToken);
        } catch (AuthTokensRepositoryException $e) {
            return new ErrorResponse($e->getMessage());
        }

        return new SuccessfulResponse([
            'token' => $token
        ]);
    }
}