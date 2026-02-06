<?php

declare(strict_types=1);

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Walu\Core\Console\Command as LegacyCommand;
use Walu\Core\Console\LegacyCommandAdapter;

if (! defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

$app = require BASE_PATH . '/bootstrap/app.php';
$container = $app->container();

$application = new Application('Walu', '1.0.0');

foreach (require BASE_PATH . '/config/console.php' as $commandClass) {
    $command = $container->make($commandClass);

    if ($command instanceof SymfonyCommand) {
        $application->addCommand($command);
        continue;
    }

    if ($command instanceof LegacyCommand) {
        $application->addCommand(new LegacyCommandAdapter($command, $container));
    }
}

return $application;
