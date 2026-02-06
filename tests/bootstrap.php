<?php

declare(strict_types=1);

if (! defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

$autoload = BASE_PATH . '/vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
}

if (class_exists(\Walu\Core\Env::class)) {
    \Walu\Core\Env::load(BASE_PATH . '/.env');
}

if (class_exists(\Walu\Core\Config::class)) {
    \Walu\Core\Config::load(BASE_PATH . '/config');
}
