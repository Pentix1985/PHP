<?php

namespace Project\Http\Actions\Person;

use PDOException;
use Project\Exceptions\HttpException;
use Project\Exceptions\InvalidArgumentException;
use Project\Http\Actions\ActionsInterface;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Http\Response;
use Project\Http\SuccessfulResponse;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Psr\Log\LoggerInterface;

class CreatePerson implements ActionsInterface
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository,
        private LoggerInterface $logger,
    ){}
    public function handle(Request $request): Response
    {
        try {
           $userName = $request->jsonBodyField('user_name');
           $firstName = $request->jsonBodyField('user_first_name');
           $lastName = $request->jsonBodyField('user_last_name');
           $password = $request->jsonBodyField('password');
        } catch (HttpException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $newPerson = Person::createFrom(
                $userName,
                $password,
                new Name(
                    $firstName,
                    $lastName
                )
            );
        } catch (InvalidArgumentException $e) {
            return new ErrorResponse($e->getMessage());
        }

        try {
            $this->usersRepository->savePerson($newPerson);
        } catch (PDOException $e) {
            return new ErrorResponse($e->getMessage());
        }

        $this->logger->info("Person created: " . $newPerson->getUUIDString());

        return new SuccessfulResponse([
            'uuid' => $newPerson->getUUIDString(),
        ]);
    }
}