<?php

namespace Project\Http\Actions\Person;

use PDOException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\UserAlreadyExistException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class CreatePerson implements ActionsInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ){}
    public function handle(Request $request): Response
    {
        try {
           $userName = $request->jsonBodyField('user_name');
           $firstName = $request->jsonBodyField('user_first_name');
           $lastName = $request->jsonBodyField('user_last_name');
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $newUserUUID = UUID::random();

        try {
            $newPerson = new Person(
                new UUID($newUserUUID),
                $userName,
                new Name($firstName, $lastName)
            );
        } catch (InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->usersRepository->savePerson($newPerson);
        } catch (PDOException $e) {
            return new ErrorResponse($e->getMessage());
        }

        return new SuccessfulResponse([
            'uuid' => (string)$newUserUUID,
        ]);
    }
}