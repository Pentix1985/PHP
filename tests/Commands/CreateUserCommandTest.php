<?php

namespace ProjectTests\Commands;

use ProjectTests\DummyLogger;
use PHPUnit\Framework\TestCase;
use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Exceptions\ArgumentsException;
use Project\Exceptions\CommandException;
use Project\Exceptions\UserNotFoundException;
use Project\Person;
use Project\Repositories\DummyUsersRepository;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;

class CreateUserCommandTest extends TestCase
{
    // Проверяем, что команда создания пользователя бросает исключение,
    // если пользователь с таким именем уже существует
    /**
     * @throws ArgumentsException
     */
    public function testItThrowsAnExceptionWhenUserAlreadyExists(): void
    {
        // Создаём объект команды
        // У команды одна зависимость - UsersRepositoryInterface
        $command = new CreatePersonCommand(
        // здесь должна быть реализация UsersRepositoryInterface
            new DummyUsersRepository(),
            new DummyLogger()
        );
        // Описываем тип ожидаемого исключения
        $this->expectException(CommandException::class);
        // и его сообщение
        $this->expectExceptionMessage('User already exists: Ivan');
        // Запускаем команду с аргументами
        $command->handle(new Arguments(['username' => 'Ivan', 'password' => 'password']));
    }

    private function makeUsersRepository(): UsersRepositoryInterface
    {
        return new class implements UsersRepositoryInterface {
            public function savePerson(Person $user): void
            {
            }

            public function getPersonByUUID(UUID $uuid): Person
            {
                throw new UserNotFoundException("Not found");
            }

            public function getByPersonName(string $username): Person
            {
                throw new UserNotFoundException("Not found");
            }

            public function updatePersonInfo(array $personNewProps): void
            {
                // TODO: Implement updatePersonInfo() method.
            }

            public function deletePerson(UUID $uuid): void
            {
                // TODO: Implement deletePerson() method.
            }
        };
    }

    /**
     * @throws CommandException
     */
    public function testItRequiresLastName(): void
    {
        // Передаём в конструктор команды объект, возвращаемый нашей функцией
        $command = new CreatePersonCommand($this->makeUsersRepository(), new DummyLogger());
        $this->expectException(ArgumentsException::class);
        $this->expectExceptionMessage('No such argument: last_name');
        $command->handle(new Arguments([
            'username' => 'Ivan',
            'password' => 'some_password',
            'first_name' => 'Ivan',
        ]));
    }

    // Тест проверяет, что команда действительно требует имя пользователя

    /**
     * @throws CommandException
     */
    public function testItRequiresFirstName(): void
    {
        // Вызываем ту же функцию
        $command = new CreatePersonCommand($this->makeUsersRepository(), new DummyLogger());
        $this->expectException(ArgumentsException::class);
        $this->expectExceptionMessage('No such argument: first_name');
        $command->handle(new Arguments([
            'username' => 'Ivan',
            'password' => 'some_password',
        ]));
    }

    // Тест, проверяющий, что команда сохраняет пользователя в репозитории

    /**
     * @throws ArgumentsException
     * @throws CommandException
     */
    public function testItSavesUserToRepository(): void
    {
        // Создаём объект анонимного класса
        $usersRepository = new class implements UsersRepositoryInterface {
            // В этом свойстве мы храним информацию о том,
            // был ли вызван метод save
            private bool $called = false;

            public function savePerson(Person $user): void
            {
            // Запоминаем, что метод save был вызван
                $this->called = true;
            }

            public function getPersonByUUID(UUID $uuid): Person
            {
                throw new UserNotFoundException("Not found");
            }

            public function getByPersonName(string $username): Person
            {
                throw new UserNotFoundException("Not found");
            }
            // Этого метода нет в контракте UsersRepositoryInterface,
            // но ничто не мешает его добавить.
            // С помощью этого метода мы можем узнать,
            // был ли вызван метод save
            public function wasCalled(): bool
            {
                return $this->called;
            }

            public function updatePersonInfo(array $personNewProps): void
            {
                // TODO: Implement updatePersonInfo() method.
            }

            public function deletePerson(UUID $uuid): void
            {
                // TODO: Implement deletePerson() method.
            }
        };
        // Передаём наш мок в команду
        $command = new CreatePersonCommand($usersRepository, new DummyLogger());
        // Запускаем команду
        $command->handle(new Arguments([
            'username' => 'Ivan',
            'password' => 'some_password',
            'first_name' => 'Ivan',
            'last_name' => 'Nikitin',
        ]));
        // Проверяем утверждение относительно мока,
        // а не утверждение относительно команды
        $this->assertTrue($usersRepository->wasCalled());
    }

    public function testItRequiresPassword(): void {
        $command = new CreatePersonCommand(
            $this->makeUsersRepository(),
            new DummyLogger()
        );

        $this->expectException(ArgumentsException::class);
        $this->expectExceptionMessage('No such argument: password');

        $command->handle(new Arguments([
            'username' => 'Ivan',
        ]));
    }
}