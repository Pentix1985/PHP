<?php

use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Commands\CreateUser;
use Project\Commands\FakeData\PopulateDB;
use Project\Commands\Persons\UpdateUser;
use Project\Commands\Posts\DeletePost;
use Project\Exceptions\CommandException;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Application;

$container = require __DIR__ . '/bootstrap.php';

$application = new Application();

$commandsClasses = [
    CreateUser::class,
    DeletePost::class,
    UpdateUser::class,
    PopulateDB::class
];

foreach ($commandsClasses as $commandClass) {
    // Посредством контейнера
    // создаём объект команды
    $command = $container->get($commandClass);
    // Добавляем команду к приложению
    $application->add($command);
}
// Запускаем приложение
$application->run();

