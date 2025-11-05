<?php

use Project\Exceptions\AppException;
use Project\Http\Actions\Comment\CreateComment;
use Project\Http\Actions\Comment\FindCommentByUuid;
use Project\Http\Actions\Like\AddCommentLike;
use Project\Http\Actions\Like\AddPostLike;
use Project\Http\Actions\Person\CreatePerson;
use Project\Http\Actions\Person\DeletePerson;
use Project\Http\Actions\Person\FindByPersonName;
use Project\Http\Actions\Person\UpdatePerson;
use Project\Http\Actions\Post\CreatePost;
use Project\Http\Actions\Post\FindPostByUuid;
use Project\Http\ErrorResponse;
use Project\Http\Request;
use Project\Exceptions\HttpException;

$container = require __DIR__ . '/bootstrap.php';

$request = new Request(
    $_GET,
    $_SERVER,
    file_get_contents('php://input'),
);

try {
    $path = $request->path();
} catch (HttpException) {
    (new ErrorResponse)->send();
    return;
}

try {
    $method = $request->method();
} catch (HttpException) {
    (new ErrorResponse)->send();
    return;
}

// CRUD
// Ассоциируем маршруты с именами классов действий,
// вместо готовых объектов
$routes = [
    'GET' => [
        '/users/show' => FindByPersonName::class,
        '/posts/show' => FindPostByUuid::class,
        '/comments/show' => FindCommentByUuid::class,
    ],
    'POST' => [
        '/users/create' => CreatePerson::class,
        '/posts/create' => CreatePost::class,
        '/comments/create' => CreateComment::class,
        '/liked_post/create' => AddPostLike::class,
        '/liked_comment/create' => AddCommentLike::class
    ],
    'PATCH' => [
        '/users/update' => UpdatePerson::class
    ],
    'DELETE' => [
        '/users/delete' => DeletePerson::class
    ]
];

if (!array_key_exists($method, $routes)) {
    (new ErrorResponse("Route not found: $method $path"))->send();
    return;
}
if (!array_key_exists($path, $routes[$method])) {
    (new ErrorResponse("Route not found: $method $path"))->send();
    return;
}

// Получаем имя класса действия для маршрута
$actionClassName = $routes[$method][$path];

// С помощью контейнера
// создаём объект нужного действия
$action = $container->get($actionClassName);

try {
    $response = $action->handle($request);
} catch (AppException $e) {
    (new ErrorResponse($e->getMessage()))->send();
}
$response->send();
