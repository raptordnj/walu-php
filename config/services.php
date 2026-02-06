<?php

declare(strict_types=1);

use Walu\Core\Cache\CacheManager;
use Walu\Core\Config;
use Walu\Core\Console\Artisan;
use Walu\Core\Cookie\CookieJar;
use Walu\Core\Crypt\Encrypter;
use Walu\Core\Database;
use Walu\Core\Database\Migrations\Migrator;
use Walu\Core\Error\ExceptionHandler;
use Walu\Core\Events\EventDispatcher;
use Walu\Core\Filesystem\FileManager;
use Walu\Core\Filesystem\FilesystemManager;
use Walu\Core\Hash\Hasher;
use Walu\Core\Logger;
use Walu\Core\Auth\AuthManager;
use Walu\Core\Auth\Gate;
use Walu\Core\Auth\Sentinel;
use Walu\Core\Mail\MailManager;
use Walu\Core\Notifications\NotificationManager;
use Walu\Core\Queue\QueueManager;
use Walu\Core\Queue\SyncQueue;
use Walu\Core\Bus\Dispatcher as BusDispatcher;
use Walu\Core\Session\SessionManager;
use Walu\Core\Http\HttpClient;
use Walu\Core\Translation\Translator;
use Walu\Core\Url\UrlGenerator;
use Walu\Core\Validation\ValidationFactory;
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
    Sentinel::class => [
        'class' => Sentinel::class,
        'arguments' => [AuthManager::class, Database::class, Config::class],
        'shared' => true,
    ],
    HttpClient::class => [
        'class' => HttpClient::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    EventDispatcher::class => [
        'class' => EventDispatcher::class,
        'arguments' => [\Walu\Core\Container::class],
        'shared' => true,
    ],
    FilesystemManager::class => [
        'class' => FilesystemManager::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    FileManager::class => [
        'class' => FileManager::class,
        'arguments' => [],
        'shared' => true,
    ],
    Hasher::class => [
        'class' => Hasher::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    Encrypter::class => [
        'class' => Encrypter::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    ValidationFactory::class => [
        'class' => ValidationFactory::class,
        'arguments' => [],
        'shared' => true,
    ],
    SyncQueue::class => [
        'class' => SyncQueue::class,
        'arguments' => [\Walu\Core\Container::class],
        'shared' => true,
    ],
    QueueManager::class => [
        'class' => QueueManager::class,
        'arguments' => [SyncQueue::class],
        'shared' => true,
    ],
    BusDispatcher::class => [
        'class' => BusDispatcher::class,
        'arguments' => [\Walu\Core\Container::class],
        'shared' => true,
    ],
    MailManager::class => [
        'class' => MailManager::class,
        'arguments' => [Logger::class, View::class],
        'shared' => true,
    ],
    NotificationManager::class => [
        'class' => NotificationManager::class,
        'arguments' => [Logger::class],
        'shared' => true,
    ],
    Translator::class => [
        'class' => Translator::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    UrlGenerator::class => [
        'class' => UrlGenerator::class,
        'arguments' => [Config::class],
        'shared' => true,
    ],
    Gate::class => [
        'class' => Gate::class,
        'arguments' => [AuthManager::class, Sentinel::class],
        'shared' => true,
    ],
    CookieJar::class => [
        'class' => CookieJar::class,
        'arguments' => [],
        'shared' => true,
    ],
    Artisan::class => [
        'class' => Artisan::class,
        'arguments' => [],
        'shared' => true,
    ],
    SessionManager::class => [
        'class' => SessionManager::class,
        'arguments' => [Config::class, Database::class],
        'shared' => true,
    ],
];
