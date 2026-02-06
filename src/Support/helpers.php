<?php

declare(strict_types=1);

use Walu\Core\App;
use Walu\Core\Config;
use Walu\Core\Env;
use Walu\Core\Response;
use Walu\Support\FakerManager;
use Walu\Core\Auth\AuthManager;
use Walu\Core\Session\SessionManager;

if (! function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return Env::get($key, $default);
    }
}

if (! function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::getInstance()->get($key, $default);
    }
}

if (! function_exists('app')) {
    function app(?string $abstract = null): mixed
    {
        $app = App::getInstance();
        if ($abstract === null) {
            return $app;
        }
        return $app->container()->make($abstract);
    }
}

if (! function_exists('view')) {
    function view(?string $template = null, array $data = []): mixed
    {
        $view = App::getInstance()->view();
        if ($template === null) {
            return $view;
        }
        return $view->render($template, $data);
    }
}

if (! function_exists('response')) {
    function response(string $body = '', int $status = 200, array $headers = []): Response
    {
        return new Response($body, $status, $headers);
    }
}

if (! function_exists('redirect')) {
    function redirect(string $url, int $status = 302): Response
    {
        return Response::redirect($url, $status);
    }
}

if (! function_exists('cache')) {
    function cache(?string $key = null, mixed $default = null): mixed
    {
        $manager = App::getInstance()->cache();
        if ($key === null) {
            return $manager;
        }
        return $manager->get($key, $default);
    }
}

if (! function_exists('db')) {
    function db(?string $connection = null): mixed
    {
        if (class_exists(\Illuminate\Database\DatabaseManager::class)) {
            /** @var \Illuminate\Database\DatabaseManager $manager */
            $manager = app(\Illuminate\Database\DatabaseManager::class);
            return $connection ? $manager->connection($connection) : $manager;
        }

        return app(\Walu\Core\Database::class);
    }
}

if (! function_exists('auth')) {
    function auth(): AuthManager
    {
        return App::getInstance()->container()->make(AuthManager::class);
    }
}

if (! function_exists('session')) {
    function session(string|array|null $key = null, mixed $default = null): mixed
    {
        /** @var SessionManager $manager */
        $manager = App::getInstance()->container()->make(SessionManager::class);

        if ($key === null) {
            return $manager;
        }

        if (is_array($key)) {
            foreach ($key as $sessionKey => $value) {
                $manager->put((string) $sessionKey, $value);
            }
            return null;
        }

        return $manager->get($key, $default);
    }
}

if (! function_exists('user')) {
    function user(): ?array
    {
        return auth()->user();
    }
}

if (! function_exists('dump')) {
    function dump(mixed ...$vars): void
    {
        if (class_exists(\Symfony\Component\VarDumper\VarDumper::class)) {
            foreach ($vars as $var) {
                \Symfony\Component\VarDumper\VarDumper::dump($var);
            }
            return;
        }

        foreach ($vars as $var) {
            var_dump($var);
        }
    }
}

if (! function_exists('dd')) {
    function dd(mixed ...$vars): never
    {
        dump(...$vars);
        exit(1);
    }
}

if (! function_exists('faker')) {
    function faker(?string $locale = null): FakerManager
    {
        static $instances = [];
        $locale = $locale ?: 'en_US';
        if (! isset($instances[$locale])) {
            $instances[$locale] = new FakerManager($locale);
        }
        return $instances[$locale];
    }
}

if (! function_exists('fake')) {
    function fake(?string $locale = null): FakerManager
    {
        return faker($locale);
    }
}

if (! function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return App::getInstance()->basePath($path);
    }
}

if (! function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return App::getInstance()->appPath($path);
    }
}

if (! function_exists('config_path')) {
    function config_path(string $path = ''): string
    {
        return App::getInstance()->configPath($path);
    }
}

if (! function_exists('storage_path')) {
    function storage_path(string $path = ''): string
    {
        return App::getInstance()->storagePath($path);
    }
}

if (! function_exists('resource_path')) {
    function resource_path(string $path = ''): string
    {
        return App::getInstance()->resourcePath($path);
    }
}

if (! function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return App::getInstance()->publicPath($path);
    }
}

if (! function_exists('database_path')) {
    function database_path(string $path = ''): string
    {
        return App::getInstance()->databasePath($path);
    }
}

if (! function_exists('collect')) {
    function collect(iterable $items = []): object
    {
        if (class_exists(\Illuminate\Support\Collection::class)) {
            return new \Illuminate\Support\Collection($items);
        }

        return new \Walu\Bridge\Laravel\Support\Collection($items);
    }
}

if (! function_exists('value')) {
    function value(mixed $value, mixed ...$args): mixed
    {
        return $value instanceof \Closure ? $value(...$args) : $value;
    }
}

if (! function_exists('data_get')) {
    function data_get(mixed $target, string|int|null $key, mixed $default = null): mixed
    {
        if ($key === null) {
            return $target;
        }

        foreach (explode('.', (string) $key) as $segment) {
            if (is_array($target) && array_key_exists($segment, $target)) {
                $target = $target[$segment];
                continue;
            }

            if (is_object($target) && isset($target->{$segment})) {
                $target = $target->{$segment};
                continue;
            }

            return $default;
        }

        return $target;
    }
}

if (! function_exists('vite')) {
    /**
     * @param string|array<int, string> $entries
     */
    function vite(string|array $entries): string
    {
        $entries = is_array($entries) ? $entries : [$entries];
        $dev = (bool) env('VITE_DEV', false);
        $server = rtrim((string) env('VITE_DEV_SERVER', 'http://localhost:5173'), '/');

        if ($dev) {
            $tags = [
                '<script type="module" src="' . $server . '/@vite/client"></script>',
            ];
            foreach ($entries as $entry) {
                $tags[] = '<script type="module" src="' . $server . '/' . ltrim($entry, '/') . '"></script>';
            }
            return implode("\n", $tags);
        }

        $manifestPath = BASE_PATH . '/public/build/manifest.json';
        if (! is_file($manifestPath)) {
            return '<link rel="stylesheet" href="/assets/app.css">';
        }

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        if (! is_array($manifest)) {
            return '';
        }

        $cssFiles = [];
        $jsFiles = [];

        foreach ($entries as $entry) {
            if (! isset($manifest[$entry])) {
                continue;
            }

            $item = $manifest[$entry];
            if (isset($item['file'])) {
                $jsFiles[] = '/build/' . $item['file'];
            }

            if (! empty($item['css']) && is_array($item['css'])) {
                foreach ($item['css'] as $css) {
                    $cssFiles[] = '/build/' . $css;
                }
            }

            if (! empty($item['imports']) && is_array($item['imports'])) {
                foreach ($item['imports'] as $import) {
                    if (! isset($manifest[$import])) {
                        continue;
                    }
                    $importItem = $manifest[$import];
                    if (isset($importItem['file'])) {
                        $jsFiles[] = '/build/' . $importItem['file'];
                    }
                    if (! empty($importItem['css']) && is_array($importItem['css'])) {
                        foreach ($importItem['css'] as $css) {
                            $cssFiles[] = '/build/' . $css;
                        }
                    }
                }
            }
        }

        $cssFiles = array_values(array_unique($cssFiles));
        $jsFiles = array_values(array_unique($jsFiles));

        $tags = [];
        foreach ($cssFiles as $css) {
            $tags[] = '<link rel="stylesheet" href="' . $css . '">';
        }
        foreach ($jsFiles as $js) {
            $tags[] = '<script type="module" src="' . $js . '"></script>';
        }

        return implode("\n", $tags);
    }
}
