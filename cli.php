<?php

use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Exceptions\AppException;
use Project\Exceptions\CommandException;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\Comment;
use Project\Repositories\SqliteCommentsRepository;
use Project\Repositories\SqlitePostsRepository;
use Project\Repositories\SqliteUsersRepository;
use Project\UUID;

require_once __DIR__ . '/vendor/autoload.php';

//Создаём объект подключения к SQLite
$connection = new PDO('sqlite:' . __DIR__ . '/identifier.sqlite');

// Создаём объект SQLite-репозитория
$commentsRepository = new SqliteCommentsRepository($connection);

//$command = new CreatePersonCommand($usersRepository);

try {
    $x = $commentsRepository->getCommentByUUID(new UUID('ef7b2752-165b-4a79-bf38-302ebaff8f3b'));
    echo $x->getText();
} catch (AppException $e) {
    // Выводим сообщения об ошибках
    echo "{$e->getMessage()}\n";
}