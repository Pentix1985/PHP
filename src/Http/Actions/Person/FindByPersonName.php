<?php

namespace Project\Http\Actions\Person;

use Project\Exceptions\HttpException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Actions\ActionsInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\Http\ErrorResponse;
use Project\Http\Response;
use Project\Http\Request;
use Project\Http\SuccessfulResponse;

class FindByPersonName implements ActionsInterface
{
    // Нам понадобится репозиторий пользователей,
    // внедряем его контракт в качестве зависимости
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ) {
    }
    // Функция, описанная в контракте
    public function handle(Request $request): Response
    {
        try {
            // Пытаемся получить искомое имя пользователя из запроса
            $username = $request->query('username');
        } catch (HttpException $e) {
            // Если в запросе нет параметра username -
            // возвращаем неуспешный ответ,
            // сообщение об ошибке берём из описания исключения
            return new ErrorResponse($e->getMessage());
        }
        try {
            // Пытаемся найти пользователя в репозитории
            $user = $this->usersRepository->getByPersonName($username);
        } catch (UserNotFoundException $e) {
            // Если пользователь не найден -
            // возвращаем неуспешный ответ
            return new ErrorResponse($e->getMessage());
        }
        // Возвращаем успешный ответ
        return new SuccessfulResponse([
            'username' => $user->getPersonName(),
            'name' => $user->getFullName()->getFirstName() . ' ' . $user->getFullName()->getLastName(),
        ]);
    }
}