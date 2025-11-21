<?php

use Faker\Provider\ru_RU\Internet;
use Faker\Provider\Lorem;
use Faker\Provider\ru_RU\Person;
use Faker\Provider\ru_RU\Text;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Project\Container\DIContainer;
use Project\Http\Auth\AuthenticationInterface;
use Project\Http\Auth\BearerTokenAuthentication;
use Project\Http\Auth\JsonBodyUuidAuthentication;
use Project\Http\Auth\PasswordAuthentication;
use Project\Http\Auth\PasswordAuthenticationInterface;
use Project\Http\Auth\TokenAuthenticationInterface;
use Project\Repositories\AuthTokensRepositoryInterface;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\LikesCommentRepositoryInterface;
use Project\Repositories\LikesPostRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\SqliteAuthTokensRepository;
use Project\Repositories\SqliteCommentLikesRepository;
use Project\Repositories\SqliteCommentsRepository;
use Project\Repositories\SqlitePostLikesRepository;
use Project\Repositories\SqlitePostsRepository;
use Project\Repositories\SqliteUsersRepository;
use Project\Repositories\UsersRepositoryInterface;
use Psr\Log\LoggerInterface;

require_once __DIR__ . '/vendor/autoload.php';

// Загружаем переменные окружения из файла .env
\Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();

// Создаём объект контейнера ..
$container = new DIContainer();
$logger = (new Logger('blog'));

if ('yes' === $_SERVER['LOG_TO_FILES']) {
    $logger
        ->pushHandler(new StreamHandler(
            __DIR__ . '/logs/blog.log'
        ))
        ->pushHandler(new StreamHandler(
            __DIR__ . '/logs/blog.error.log',
            level: Logger::ERROR,
            bubble: false,
        ));
}

// Включаем логирование в консоль,
// если переменная окружения LOG_TO_CONSOLE
// содержит значение 'yes'
if ('yes' === $_SERVER['LOG_TO_CONSOLE']) {
    $logger
        ->pushHandler(
            new StreamHandler("php://stdout")
        );
}

$container->bind(
    PDO::class,
    new PDO('sqlite:' . __DIR__ . '/' . $_SERVER['SQLITE_DB_PATH'])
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

$container->bind(
    LoggerInterface::class,
    $logger
);

$container->bind(
    AuthenticationInterface::class,
    JsonBodyUuidAuthentication::class
);

$container->bind(
    AuthenticationInterface::class,
    PasswordAuthentication::class);

$container->bind(
    PasswordAuthenticationInterface::class,
    PasswordAuthentication::class
);
$container->bind(
    AuthTokensRepositoryInterface::class,
    SqliteAuthTokensRepository::class
);

$container->bind(
    PasswordAuthenticationInterface::class,
    PasswordAuthentication::class
);
$container->bind(
    TokenAuthenticationInterface::class,
    BearerTokenAuthentication::class
);

$faker = new \Faker\Generator();

// Инициализируем необходимые нам виды данных
$faker->addProvider(new Person($faker));
$faker->addProvider(new Text($faker));
$faker->addProvider(new Internet($faker));
$faker->addProvider(new Lorem($faker));

$container->bind(
    \Faker\Generator::class,
    $faker
);

return $container;
