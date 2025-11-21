<?php

namespace Commands;

use Symfony\Component\Console\Tester\CommandTester;
use PHPUnit\Framework\TestCase;
use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Commands\CreateUser;
use Project\Exceptions\UserNotFoundException;
use Project\Person;
use Project\Repositories\DummyUsersRepository;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use ProjectTests\DummyLogger;
use Symfony\Component\Console\Exception\ExceptionInterface;
use Symfony\Component\Console\Exception\RuntimeException;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

class CreateUserCommandSymfonyConsoleTest extends TestCase
{
    public function testItRequiresLastName(): void
    {
        // Тестируем новую команду
        $command = new CreateUser(
            $this->makeUsersRepository(),
        );
        // Меняем тип ожидаемого исключения ..
        $this->expectException(RuntimeException::class);
        // .. и его сообщение
        $this->expectExceptionMessage(
            'Not enough arguments (missing: "last_name").'
        );
        // Запускаем команду методом run вместо handle
        $command->run(
            // Передаём аргументы как ArrayInput,
            // а не Arguments
            // Сами аргументы не меняются
            new ArrayInput([
                'username' => 'Ivan',
                'password' => 'some_password',
                'first_name' => 'Ivan',
            ]),
            // Передаём также объект,
            // реализующий контракт OutputInterface
            // Нам подойдёт реализация,
            // которая ничего не делает
            new NullOutput()
        );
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
     * @throws ExceptionInterface
     */
    public function testItRequiresPassword(): void
    {
        $command = new CreateUser(
            new DummyUsersRepository()
        );

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Not enough arguments (missing: "first_name, last_name, password"'
        );
        $command->run(
            new ArrayInput([
                'username' => 'Ivan',
            ]),
            new NullOutput()
        );
    }

    public function testItRequiresFirstName(): void
    {
        $command = new CreateUser(
            $this->makeUsersRepository()
        );
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Not enough arguments (missing: "first_name, last_name").'
        );
        $command->run(
            new ArrayInput([
                'username' => 'Ivan',
                'password' => 'some_password',
            ]),
            new NullOutput()
        );
    }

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

    public function testIsExecuteFunctionSUCCESSUserCreated()
    {
        $command = new CreateUser(
            $this->makeUsersRepository()
        );

        $commandTester = new CommandTester($command);

        $commandTester->execute([
            'username' => 'user123511',
            'first_name' => 'Ivan',
            'last_name' => 'Nikitin',
            'password' => 'some_password'
        ]);

        $commandTester->assertCommandIsSuccessful();
    }

    /**
     * @throws ExceptionInterface
     */
    public function testIsExecuteFunctionFAILUREUserAlreadyExists()
    {
        $command = new CreateUser(
            new DummyUsersRepository()
        );

        $commandTester = new CommandTester($command);

        $commandTester->execute([
            'username' => 'user123',
            'first_name' => 'first',
            'last_name' => 'last',
            'password' => 'password'
        ]);

        $this->assertSame(1, $commandTester->getStatusCode());
    }
}