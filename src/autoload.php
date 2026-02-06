<?php

declare(strict_types=1);

require BASE_PATH . '/src/Support/laravel.php';
require BASE_PATH . '/src/Support/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'Walu\\' => BASE_PATH . '/src/',
        'App\\'  => BASE_PATH . '/src/App/',
        'Database\\Seeders\\' => BASE_PATH . '/database/seeders/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

        if (is_file($file)) {
            require $file;
        }

        return;
    }
});
