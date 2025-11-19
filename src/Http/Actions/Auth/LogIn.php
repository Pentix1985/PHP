<?php

namespace Project\Http\Actions\Auth;

use DateTimeImmutable;
use Project\Exceptions\AuthException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\Auth\AuthToken;
use Project\Http\Auth\PasswordAuthenticationInterface;
use Project\Http\Request;
use Project\Http\Response;
use Project\Repositories\AuthTokensRepositoryInterface;
use Project\Http\ErrorResponse;
use Project\Http\SuccessfulResponse;

class LogIn implements ActionsInterface
{
    public function __construct(
        // Авторизация по паролю
        private PasswordAuthenticationInterface $passwordAuthentication,
        // Репозиторий токенов
        private AuthTokensRepositoryInterface $authTokensRepository
    ) {
    }
    public function handle(Request $request): Response
    {
        // Аутентифицируем пользователя
        try {
            $user = $this->passwordAuthentication->user($request);
        } catch (AuthException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $authToken = new AuthToken(
            bin2hex(random_bytes(40)),
            $user->getUUID(),
            // Срок годности - 1 день
            (new DateTimeImmutable())->modify('+1 day')
        );

        $this->authTokensRepository->save($authToken);

        return new SuccessfulResponse([
            'token' => $authToken->token(),
        ]);
    }
}