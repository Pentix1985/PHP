<?php

use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Exceptions\AppException;

$container = require __DIR__ . '/bootstrap.php';

$command = $container->get(CreatePersonCommand::class);

try {
    $command->handle(Arguments::fromArgv($argv));
} catch (AppException $e) {
    echo "{$e->getMessage()}\n";
}

