<?php

namespace Project\Http\Actions\Person;

use Project\Exceptions\HttpException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\UsersRepositoryInterface;

class UpdatePerson implements ActionsInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ){}
    public function handle(Request $request): Response
    {
        $dbRequestItems = [];

        try {
           $userUUID = $request->jsonBodyField('user_uuid');
           $userName = $request->jsonBodyField('user_new_name');
           $firstName = $request->jsonBodyField('user_new_first_name');
           $lastName = $request->jsonBodyField('user_new_last_name');
            if ($userUUID != 'empty') $dbRequestItems['uuid'] = $userUUID;
            if ($userName != 'empty') $dbRequestItems['username'] = $userName;
            if ($firstName != 'empty')$dbRequestItems['first_name'] = $firstName;
            if ($lastName != 'empty')$dbRequestItems['last_name'] = $lastName;
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->usersRepository->updatePersonInfo($dbRequestItems);

        return new SuccessfulResponse([
            'uuid' => (string)$userUUID,
        ]);
    }
}