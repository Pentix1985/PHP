<?php

namespace Project\Repositories;

use PDOStatement;
use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
use PDO;
use Project\UUID;

class SqliteUsersRepository implements UsersRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ){}

    public function updatePersonInfo(array $personNewProps): void
    {
        $preparedSetRequest = [];

        foreach ($personNewProps as $name => $value) {
            $str = $name . ' = :' . $name;
            array_push($preparedSetRequest, $str);
        }

        $str = implode(',', $preparedSetRequest);

        $statement = $this->connection->prepare(
            "UPDATE users
                    SET 
                       $str
                    WHERE users.uuid = :uuid"
        );

        $executeSetRequest = [];

        foreach ($personNewProps as $name => $value) {
            $str = ':' . $name;
            $executeSetRequest[$str] = $value;
        }

        $statement->execute($executeSetRequest);
    }

    public function savePerson(Person $user): void
    {
        // Подготавливаем запрос
        $statement = $this->connection->prepare(
            'INSERT INTO 
                        users (uuid, username, password, first_name, last_name)
                    VALUES 
                        (:uuid, :username, :password, :first_name, :last_name)
                    ON CONFLICT (uuid) DO UPDATE SET
                        first_name = :first_name,
                        last_name = :last_name'
        );
        // Выполняем запрос с конкретными значениями
        $statement->execute([
            ':first_name' => $user->getFullName()->getFirstName(),
            ':last_name' => $user->getFullName()->getLastName(),
            ':uuid' => (string)$user->getUUID(),
            ':username' => $user->getPersonName(),
            ':password' => $user->getHashedPassword(),
        ]);
    }

    public function deletePerson(UUID $uuid): void
    {
        $statement = $this->connection->prepare(
            "DELETE FROM users WHERE uuid = :uuid"
        );

        $statement->execute([
           ':uuid' => (string)$uuid
        ]);
    }

    /**
     * @throws InvalidArgumentException
     * @throws UserNotFoundException
     */
    public function getPersonByUUID(UUID $uuid): Person {
        $statement = $this->connection->prepare(
            'SELECT * FROM users WHERE uuid = :uuid'
        );

        $statement->execute([
            ':uuid' => (string)$uuid,
        ]);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        // Бросаем исключение, если пользователь не найден
        if (false === $result) {
            throw new UserNotFoundException(
                "Cannot get user: $uuid"
            );
        }
        return new Person(
            new UUID($result['uuid']),
            $result['username'],
            $result['password'],
            new Name($result['first_name'], $result['last_name'])
        );
    }

    /**
     * @throws UserNotFoundException
     * @throws InvalidArgumentException
     */
    public function getByPersonName(string $personName): Person
    {
        $statement = $this->connection->prepare(
            'SELECT * FROM users WHERE username = :username'
        );

        $statement->execute([
            ':username' => $personName,
        ]);

        return $this->getUser($statement, $personName);
    }

    /**
     * @throws InvalidArgumentException
     * @throws UserNotFoundException
     */
    private function getUser(PDOStatement $statement, string $personName): Person {
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        if (false === $result) {
            throw new UserNotFoundException(
                "Cannot find user: $personName"
            );
        }

        // Создаём объект пользователя с полем username
        return new Person(
            new UUID($result['uuid']),
            $result['username'],
            $result['password'],
            new Name($result['first_name'], $result['last_name'])
        );
    }
}