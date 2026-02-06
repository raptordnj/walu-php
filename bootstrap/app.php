<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Reference;
use Walu\Core\App;
use Walu\Core\Config;
use Walu\Core\Container;
use Walu\Core\Env;
use Walu\Core\Error\ErrorHandler;
use Walu\Core\Error\ExceptionHandler;
use Walu\Core\Router;
use Walu\Core\Request;
use Walu\Bridge\Laravel\Support\Facades\Facade;

if (! defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

$vendor = BASE_PATH . '/vendor/autoload.php';
if (is_file($vendor)) {
    require $vendor;
} else {
    require BASE_PATH . '/src/autoload.php';
}

Env::load(BASE_PATH . '/.env');

$config = Config::load(BASE_PATH . '/config');

$facadeAliases = (array) $config->get('app.aliases', []);
foreach ($facadeAliases as $alias => $class) {
    if (! is_string($alias) || ! is_string($class)) {
        continue;
    }
    if (! class_exists($alias) && ! interface_exists($alias)) {
        class_alias($class, $alias);
    }
}

$container = new Container();
$container->instance(Container::class, $container);
$container->instance(Config::class, $config);
$container->register(Request::class)->setPublic(true)->setSynthetic(true);

$services = require BASE_PATH . '/config/services.php';
foreach ($services as $id => $definition) {
    $class = $definition['class'] ?? $id;
    $def = $container->register($id, $class);
    $def->setPublic(true)->setAutowired(true)->setAutoconfigured(true);

    if (array_key_exists('shared', $definition)) {
        $def->setShared((bool) $definition['shared']);
    }

    $args = $definition['arguments'] ?? [];
    if ($args) {
        $resolved = [];
        foreach ($args as $arg) {
            if ($arg instanceof Reference) {
                $resolved[] = $arg;
                continue;
            }

            if (is_string($arg) && class_exists($arg)) {
                $resolved[] = new Reference($arg);
                continue;
            }

            $resolved[] = $arg;
        }
        $def->setArguments($resolved);
    }
}

$dbService = class_exists(\Illuminate\Database\DatabaseManager::class)
    ? \Illuminate\Database\DatabaseManager::class
    : \Walu\Core\Database::class;

$aliasMap = [
    'app' => App::class,
    'config' => Config::class,
    'cache' => \Walu\Core\Cache\CacheManager::class,
    'db' => $dbService,
    'log' => \Walu\Core\Logger::class,
    'router' => Router::class,
    'view' => \Walu\Core\View::class,
    'auth' => \Walu\Core\Auth\AuthManager::class,
    'sentinel' => \Walu\Core\Auth\Sentinel::class,
    'http' => \Walu\Core\Http\HttpClient::class,
    'request' => Request::class,
    'session' => \Walu\Core\Session\SessionManager::class,
    'events' => \Walu\Core\Events\EventDispatcher::class,
    'filesystem' => \Walu\Core\Filesystem\FilesystemManager::class,
    'files' => \Walu\Core\Filesystem\FileManager::class,
    'hash' => \Walu\Core\Hash\Hasher::class,
    'encrypter' => \Walu\Core\Crypt\Encrypter::class,
    'validator' => \Walu\Core\Validation\ValidationFactory::class,
    'queue' => \Walu\Core\Queue\QueueManager::class,
    'bus' => \Walu\Core\Bus\Dispatcher::class,
    'mail' => \Walu\Core\Mail\MailManager::class,
    'notifications' => \Walu\Core\Notifications\NotificationManager::class,
    'url' => \Walu\Core\Url\UrlGenerator::class,
    'gate' => \Walu\Core\Auth\Gate::class,
    'translator' => \Walu\Core\Translation\Translator::class,
    'artisan' => \Walu\Core\Console\Artisan::class,
    'cookie' => \Walu\Core\Cookie\CookieJar::class,
];

foreach ($aliasMap as $alias => $service) {
    $container->alias($service, $alias);
}

$router = new Router();
$container->instance(Router::class, $router);

if (class_exists(\Illuminate\Database\Capsule\Manager::class)) {
    $container->singleton(\Illuminate\Database\Capsule\Manager::class, function () use ($container) {
        return $container->make(\Walu\Core\Database::class)->capsule();
    });
    $container->singleton(\Illuminate\Database\DatabaseManager::class, function () use ($container) {
        return $container->make(\Walu\Core\Database::class)->eloquent();
    });
    $container->singleton(\Illuminate\Database\Connection::class, function () use ($container) {
        return $container->make(\Walu\Core\Database::class)->connection();
    });
    $container->singleton('db.schema', function () use ($container) {
        return $container->make(\Illuminate\Database\DatabaseManager::class)->connection()->getSchemaBuilder();
    });

    $container->make(\Illuminate\Database\Capsule\Manager::class);
}

$exceptionHandler = $container->make(ExceptionHandler::class);

$errorHandler = new ErrorHandler();
$errorHandler->register();

$app = new App($container, $router, $config, $exceptionHandler);

if (class_exists(Facade::class)) {
    Facade::setFacadeApplication($app);
}

if (class_exists(\Illuminate\Support\Facades\Facade::class)) {
    \Illuminate\Support\Facades\Facade::setFacadeApplication($app);
}

$providerInstances = [];
$providers = (array) $config->get('app.providers', []);
foreach ($providers as $providerClass) {
    if (! is_string($providerClass) || ! class_exists($providerClass)) {
        continue;
    }

    $provider = new $providerClass($app);
    if (method_exists($provider, 'register')) {
        $provider->register();
    }
    $providerInstances[] = $provider;
}

require BASE_PATH . '/config/routes.php';

register_app_services($container, BASE_PATH . '/src/App');

$container->instance(App::class, $app);

foreach ($providerInstances as $provider) {
    if (method_exists($provider, 'setApplication')) {
        $provider->setApplication($app);
    }
    if (method_exists($provider, 'boot')) {
        $provider->boot();
    }
}

return $app;

function register_app_services(Container $container, string $appPath): void
{
    if (! is_dir($appPath)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($appPath, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (! $file->isFile()) {
            continue;
        }

        if (strtolower($file->getExtension()) !== 'php') {
            continue;
        }

        $path = str_replace('\\', '/', $file->getPathname());
        $relative = substr($path, strlen(BASE_PATH . '/src/'));
        if (! str_starts_with($relative, 'App/')) {
            continue;
        }

        $class = 'App\\' . str_replace('/', '\\', substr($relative, 4, -4));

        if ($container->has($class) || $container->hasDefinition($class)) {
            continue;
        }

        $container->autowire($class, $class)->setPublic(true);
    }
}
