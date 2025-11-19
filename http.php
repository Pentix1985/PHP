<?php

use Project\Exceptions\AppException;
use Project\Http\Actions\Auth\LogIn;
use Project\Http\Actions\Auth\LogOut;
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
use Psr\Log\LoggerInterface;

$container = require __DIR__ . '/bootstrap.php';

$request = new Request(
    $_GET,
    $_SERVER,
    file_get_contents('php://input'),
);

$logger = $container->get(LoggerInterface::class);

try {
    $path = $request->path();
} catch (HttpException $e) {
    $logger->warning($e->getMessage());
    (new ErrorResponse)->send();
    return;
}

try {
    $method = $request->method();
} catch (HttpException $e) {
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
        '/logout' => LogOut::class,
        '/login' => LogIn::class,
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

if (!array_key_exists($method, $routes) || !array_key_exists($path, $routes[$method])) {
    $message = "Route not found: $method $path";
    $logger->notice($message);
    (new ErrorResponse("Route not found: $method $path"))->send();
    return;
}

// Получаем имя класса действия для маршрута
$actionClassName = $routes[$method][$path];

// С помощью контейнера
// создаём объект нужного действия

try {
    $action = $container->get($actionClassName);
    $response = $action->handle($request);
} catch (AppException $e) {
    $logger->error($e->getMessage(), ['exception' => $e]);
    (new ErrorResponse)->send();
    return;
}
$response->send();
