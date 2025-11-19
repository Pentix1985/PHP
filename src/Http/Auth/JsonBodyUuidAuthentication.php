<?php

namespace Project\Http\Auth;

use Project\Exceptions\AuthException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Request;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class JsonBodyUuidAuthentication implements AuthenticationInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository,
        private LoggerInterface $logger
    ){}

    /**
     * @throws \JsonException
     * @throws AuthException
     */
    public function user(Request $request): Person
    {
        try {
            // Получаем UUID пользователя из JSON-тела запроса;
            // ожидаем, что корректный UUID находится в поле user_uuid
            $userUuid = new UUID($request->jsonBodyField('user_uuid'));
        } catch (HttpException|InvalidArgumentException $e) {
            // Если невозможно получить UUID из запроса -
            // бросаем исключение
            throw new AuthException($e->getMessage());
        }
        try {
            // Ищем пользователя в репозитории и возвращаем его
            return $this->usersRepository->getPersonByUUID($userUuid);
        } catch (UserNotFoundException $e) {
            // Если пользователь с таким UUID не найден -
            // бросаем исключение
            $this->logger->warning("User not found", ["uuid" => $userUuid]);
            throw new AuthException($e->getMessage());
        }
    }
}