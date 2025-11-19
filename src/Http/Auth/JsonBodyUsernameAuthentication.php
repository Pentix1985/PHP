<?php

namespace Project\Http\Auth;

use Project\Exceptions\AuthException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\UserNotFoundException;
use Project\Http\Request;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;

class JsonBodyUsernameAuthentication implements AuthenticationInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ){}

    /**
     * @throws AuthException
     * @throws \JsonException
     */
    public function user(Request $request): Person
    {
        try {
            $personName = $request->jsonBodyField('person_login');
        } catch (HttpException $e) {
            throw new AuthException($e->getMessage());
        }

        try {
            return $this->usersRepository->getByPersonName($personName);
        } catch (UserNotFoundException $e) {
            throw new AuthException($e->getMessage());
        }
    }
}