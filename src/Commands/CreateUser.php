<?php

namespace Project\Commands;
use Project\Exceptions\UserNotFoundException;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;

class CreateUser extends Command
{
    public function __construct(
        // Внедряем репозиторий пользователей
        private UsersRepositoryInterface $usersRepository,
    ) {
        // Вызываем родительский конструктор
        parent::__construct();
    }

    // Метод для конфигурации команды
    protected function configure(): void
    {
        $this
            // Указываем имя команды;
            // мы будем запускать команду,
            // используя это имя
            ->setName('users:create')
            // Описание команды
            ->setDescription('Creates new user')
            // Перечисляем аргументы команды
            ->addArgument(
                // Имя аргумента;
                // его значение будет доступно
                // по этому имени
                'first_name',
                // Указание того,
                // что аргумент обязательный
                InputArgument::REQUIRED,
                // Описание аргумента
                'First name'
            )
            // Описываем остальные аргументы
            ->addArgument('last_name', InputArgument::REQUIRED, 'Last name')
            ->addArgument('username', InputArgument::REQUIRED, 'Username')
            ->addArgument('password', InputArgument::REQUIRED, 'Password');
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        // Для вывода сообщения вместо логгера
        // используем объект типа OutputInterface
        $output->writeln('Create user command started');

        // Вместо использования класса Arguments
        // получаем аргументы из объекта типа InputInterface
        $username = $input->getArgument('username');

        if ($this->userExists($username)) {
            // Используем OutputInterface вместо логгера
            $output->writeln("User already exists: $username");
            // Завершаем команду с ошибкой
            return Command::FAILURE;
        }

        // Перенесли из класса CreateUserCommand
        // Вместо Arguments используем InputInterface
        $user = Person::createFrom(
            $username,
            $input->getArgument('password'),
            new Name(
                $input->getArgument('first_name'),
                $input->getArgument('last_name')
            )
        );

        $this->usersRepository->savePerson($user);
        // Используем OutputInterface вместо логгера
        $output->writeln('User created: ' . $user->getUUID());
        // Возвращаем код успешного завершения
        return Command::SUCCESS;
    }

    // Полностью перенесли из класса CreateUserCommand
    private function userExists(string $username): bool
    {
        try {
            $this->usersRepository->getByPersonName($username);
        } catch (UserNotFoundException) {
            return false;
        }
        return true;
    }
}