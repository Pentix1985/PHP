<?php

namespace Project\Http\Auth;

use DateTimeImmutable;
use Project\Exceptions\AuthException;
use Project\Exceptions\AuthTokenNotFoundException;
use Project\Exceptions\HttpException;
use Project\Http\Auth\TokenAuthenticationInterface;
use Project\Http\Request;
use Project\Person;
use Project\Repositories\AuthTokensRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;

class BearerTokenAuthentication implements TokenAuthenticationInterface
{
    private const HEADER_PREFIX = 'Bearer ';
    public function __construct(
        // Репозиторий токенов
        private AuthTokensRepositoryInterface $authTokensRepository,
        // Репозиторий пользователей
        private UsersRepositoryInterface $usersRepository,
    ) {
    }

    public function getToken(Request $request): string
    {
        try {
            $header = $request->header('Authorization');
        } catch (HttpException $e) {
            throw new AuthException($e->getMessage());
        }

        if (!str_starts_with($header, self::HEADER_PREFIX)) {
            throw new AuthException("Malformed token: [$header]");
        }

        return mb_substr($header, strlen(self::HEADER_PREFIX));
    }

    /**
     * @throws AuthException
     */
    public function user(Request $request): Person
    {
        $token = $this->getToken($request);
        // Ищем токен в репозитории
        try {
            $authToken = $this->authTokensRepository->get($token);
        } catch (AuthTokenNotFoundException) {
            throw new AuthException("Bad token: [$token]");
        }
        // Проверяем срок годности токена
        if ($authToken->expiresOn() <= new DateTimeImmutable()) {
            throw new AuthException("Token expired: [$token]");
        }
        // Получаем UUID пользователя из токена
        $userUuid = $authToken->userUuid();
        // Ищем и возвращаем пользователя
        return $this->usersRepository->getPersonByUUID($userUuid);
    }
}