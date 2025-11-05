<?php

use Project\Container\DIContainer;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\LikesCommentRepositoryInterface;
use Project\Repositories\LikesPostRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\SqliteCommentLikesRepository;
use Project\Repositories\SqliteCommentsRepository;
use Project\Repositories\SqlitePostLikesRepository;
use Project\Repositories\SqlitePostsRepository;
use Project\Repositories\SqliteUsersRepository;
use Project\Repositories\UsersRepositoryInterface;

require_once __DIR__ . '/vendor/autoload.php';

// Создаём объект контейнера ..
$container = new DIContainer();

$container->bind(
    PDO::class,
    new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')
);

$container->bind(
    PostsRepositoryInterface::class,
    SqlitePostsRepository::class
);

$container->bind(
    UsersRepositoryInterface::class,
    SqliteUsersRepository::class
);

$container->bind(
    LikesPostRepositoryInterface::class,
    SqlitePostLikesRepository::class
);

$container->bind(
    LikesCommentRepositoryInterface::class,
    SqliteCommentLikesRepository::class
);

$container->bind(
    CommentsRepositoryInterface::class,
    SqliteCommentsRepository::class
);

return $container;
