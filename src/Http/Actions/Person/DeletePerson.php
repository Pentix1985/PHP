<?php

namespace Project\Http\Actions\Person;

use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class DeletePerson implements ActionsInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository
    ){}
    public function handle(Request $request): Response
    {
        try {
            $personUUID = new UUID($request->query('user_uuid'));
        } catch (HttpException | InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->usersRepository->deletePerson($personUUID);

        return new SuccessfulResponse([
            'uuid' => (string)$personUUID
        ]);
    }
}