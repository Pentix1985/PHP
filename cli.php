<?php

use Project\Commands\Arguments;
use Project\Commands\CreatePersonCommand;
use Project\Exceptions\CommandException;
use Psr\Log\LoggerInterface;

$container = require __DIR__ . '/bootstrap.php';

$command = $container->get(CreatePersonCommand::class);
$logger = $container->get(LoggerInterface::class);

try {
    $command->handle(Arguments::fromArgv($argv));
} catch (CommandException $e) {
    $logger->error($e->getMessage(), ['exception' => $e]);
}

