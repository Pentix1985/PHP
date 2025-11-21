<?php

namespace Project\Commands\Persons;

use Project\Exceptions\InvalidArgumentException;
use Project\Name;
use Project\Person;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;

class UpdateUser extends Command
{
    public function __construct(
        private UsersRepositoryInterface $usersRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void {
        $this
            ->setName('users:update')
            ->setDescription('Updates a user')
            ->addArgument(
                'uuid',
                InputArgument::REQUIRED,
                'UUID of a user to update'
            )
            ->addOption(
                // Имя опции
                'first-name',
                // Сокращённое имя
                'f',
                // Опция имеет значения
                InputOption::VALUE_OPTIONAL,
                // Описание
                'First name',
            )
            ->addOption(
                'last-name',
                'l',
                InputOption::VALUE_OPTIONAL,
                'Last name',
            );
    }

    /**
     * @throws InvalidArgumentException
     */
    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        // Получаем значения опций
        $firstName = $input->getOption('first-name');
        $lastName = $input->getOption('last-name');
        // Выходим, если обе опции пусты
        if (empty($firstName) && empty($lastName)) {
            $output->writeln('Nothing to update');
            return Command::SUCCESS;
        }
        // Получаем UUID из аргумента
        $uuid = new UUID($input->getArgument('uuid'));
        // Получаем пользователя из репозитория
        $user = $this->usersRepository->getPersonByUUID($uuid);
        // Создаём объект обновлённого имени
        $updatedName = new Name(
            // Берём сохранённое имя,
            // если опция имени пуста
            firstName: empty($firstName)
                ? $user->getFullName()->getFirstName() : $firstName,
            // Берём сохранённую фамилию,
            // если опция фамилии пуста
            lastName: empty($lastName)
                ? $user->getFullName()->getLastName() : $lastName,
        );
        // Создаём новый объект пользователя
        $updatedUser = new Person(
            uuid: $uuid,
            // Имя пользователя и пароль
            // оставляем без изменений
            personName: $user->getPersonName(),
            hashedPassword: $user->getHashedPassword(),
            // Обновлённое имя
            name: $updatedName
        );

        // Сохраняем обновлённого пользователя
        $this->usersRepository->savePerson($updatedUser);
        $output->writeln("User updated: $uuid");

        return Command::SUCCESS;
    }
}