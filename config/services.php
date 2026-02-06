<?php

declare(strict_types=1);

use Walu\Core\Cache\CacheManager;
use Walu\Core\Config;
use Walu\Core\Database;
use Walu\Core\Database\Migrations\Migrator;
use Walu\Core\Error\ExceptionHandler;
use Walu\Core\Logger;
use Walu\Core\Auth\AuthManager;
use Walu\Core\Session\SessionManager;
use Walu\Core\View;
use Walu\Core\View\PhpViewer;
use Walu\Core\View\TemplateViewer;

return [
    Logger::class => [
        'class' => Logger::class,
        'arguments' => [config('app.log_path')],
        'shared' => true,
    ],
    PhpViewer::class => [
        'class' => PhpViewer::class,
        'arguments' => [config('app.views_path')],
        'shared' => true,
    ],
    TemplateViewer::class => [
        'class' => TemplateViewer::class,
        'arguments' => [config('app.views_path'), config('app.cache_path')],
        'shared' => true,
    ],
    View::class => [
        'class' => View::class,
        'arguments' => [PhpViewer::class, TemplateViewer::class],
        'shared' => true,
    ],
    Database::class => [
        'class' => Database::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    CacheManager::class => [
        'class' => CacheManager::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    Migrator::class => [
        'class' => Migrator::class,
        'arguments' => [
            Database::class,
            config('database.migrations_path'),
            config('database.migrations_table'),
        ],
        'shared' => true,
    ],
    ExceptionHandler::class => [
        'class' => ExceptionHandler::class,
        'arguments' => [Config::class, Logger::class, View::class],
        'shared' => true,
    ],
    AuthManager::class => [
        'class' => AuthManager::class,
        'arguments' => [Config::class, Database::class, SessionManager::class],
        'shared' => true,
    ],
    SessionManager::class => [
        'class' => SessionManager::class,
        'arguments' => [Config::class, Database::class],
        'shared' => true,
    ],
];
