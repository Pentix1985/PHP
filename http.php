<?php

use Project\Exceptions\AppException;
use Project\Http\Actions\Comment\CreateComment;
use Project\Http\Actions\Person\FindByPersonName;
use Project\Http\Actions\Post\CreatePost;
use Project\Http\Actions\Post\DeletePost;
use Project\Http\Actions\Post\FindPostByUuid;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Exceptions\HttpException;
use Project\Repositories\SqliteCommentsRepository;
use Project\Repositories\SqlitePostsRepository;
use Project\Repositories\SqliteUsersRepository;

require_once __DIR__ . '/vendor/autoload.php';

$request = new Request(
    $_GET,
    $_SERVER,
    // Читаем поток, содержащий тело запроса
    file_get_contents('php://input')
);

try {
    // Пытаемся получить путь из запроса
    $path = $request->path();
} catch (HttpException) {
    // Отправляем неудачный ответ,
    // если по какой-то причине
    // не можем получить путь
    (new ErrorResponse)->send();
    // Выходим из программы
    return;
}

try {
    // Пытаемся получить HTTP-метод запроса
    $method = $request->method();
} catch (HttpException) {
    // Возвращаем неудачный ответ,
    // если по какой-то причине
    // не можем получить метод
    (new ErrorResponse)->send();
    return;
}

$routes = [
    // Добавили ещё один уровень вложенности
    // для отделения маршрутов,
    // применяемых к запросам с разными методами
    // Создаём действие, соответствующее пути /users/show
    'GET' => [
        '/users/show' => new FindByPersonName(
        // Действию нужен репозиторий
            new SqliteUsersRepository(
            // Репозиторию нужно подключение к БД
                new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')
            )
        ),
        '/posts/show' => new FindPostByUuid(
            new SqlitePostsRepository(
                new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')
            )
        ),
    ],
    // Второй маршрут
    'POST' => [
        '/posts/create' => new CreatePost(
            new SqlitePostsRepository(
                new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')
            ),
            new SqliteUsersRepository(
                new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')
            )
        ),
        '/posts/comment' => new CreateComment(
            new SqliteCommentsRepository(new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')),
            new SqlitePostsRepository(new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')),
            new SqliteUsersRepository(new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')),
        )
    ],
    'DELETE' => [
        '/posts' => new DeletePost(
            new SqlitePostsRepository(new PDO('sqlite:' . __DIR__ . '/identifier.sqlite')),
        )
    ]
];

// Если у нас нет маршрутов для метода запроса -
// возвращаем неуспешный ответ
if (!array_key_exists($method, $routes)) {
    (new ErrorResponse('Not found'))->send();
    return;
}

// Ищем маршрут среди маршрутов для этого метода
if (!array_key_exists($path, $routes[$method])) {
    (new ErrorResponse('Not found'))->send();
    return;
}

// Выбираем действие по методу и пути
$action = $routes[$method][$path];

try {
    // Пытаемся выполнить действие,
    // при этом результатом может быть
    // как успешный, так и неуспешный ответ
    $response = $action->handle($request);
} catch (AppException $e) {
    // Отправляем неудачный ответ,
    // если что-то пошло не так
    (new ErrorResponse($e->getMessage()))->send();
}
// Отправляем ответ
$response->send();
