<?php

declare(strict_types=1);

use Walu\Core\App;
use Walu\Core\Config;
use Walu\Core\Crypt\Encrypter;
use Walu\Core\Env;
use Walu\Core\Events\EventDispatcher;
use Walu\Core\Filesystem\FileManager;
use Walu\Core\Filesystem\FilesystemManager;
use Walu\Core\Hash\Hasher;
use Walu\Core\Logger;
use Walu\Core\Response;
use Walu\Core\Queue\QueueManager;
use Walu\Core\Translation\Translator;
use Walu\Core\Url\UrlGenerator;
use Walu\Support\FakerManager;
use Walu\Core\Auth\AuthManager;
use Walu\Core\Auth\Gate;
use Walu\Core\Auth\Sentinel;
use Walu\Core\Http\HttpClient as HttpClientManager;
use Walu\Core\Session\SessionManager;
use Walu\Core\Validation\MessageBag;
use Walu\Core\Validation\ValidationFactory;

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

if (! function_exists('back')) {
    function back(int $status = 302): Response
    {
        $url = $_SERVER['HTTP_REFERER'] ?? '/';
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

if (! function_exists('sentinel')) {
    function sentinel(): Sentinel
    {
        return App::getInstance()->container()->make(Sentinel::class);
    }
}

if (! function_exists('http')) {
    function http(): HttpClientManager
    {
        return App::getInstance()->container()->make(HttpClientManager::class);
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

if (! function_exists('lang_path')) {
    function lang_path(string $path = ''): string
    {
        return resource_path('lang' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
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

        $manifestCandidates = [
            BASE_PATH . '/public/build/manifest.json',
            BASE_PATH . '/public/build/.vite/manifest.json',
        ];
        $manifestPath = null;
        foreach ($manifestCandidates as $candidate) {
            if (is_file($candidate)) {
                $manifestPath = $candidate;
                break;
            }
        }
        if ($manifestPath === null) {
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

if (! function_exists('resolve')) {
    function resolve(string $abstract, array $parameters = []): mixed
    {
        return app()->make($abstract, $parameters);
    }
}

if (! function_exists('request')) {
    function request(?string $key = null, mixed $default = null): mixed
    {
        try {
            $req = app(\Walu\Core\Request::class);
        } catch (\Throwable) {
            $req = \Walu\Core\Request::capture();
        }
        if ($key === null) {
            return $req;
        }
        return $req->input($key, $default);
    }
}

if (! function_exists('logger')) {
    function logger(?string $message = null, array $context = []): Logger
    {
        /** @var Logger $logger */
        $logger = app(Logger::class);
        if ($message !== null) {
            $logger->info($message, $context);
        }
        return $logger;
    }
}

if (! function_exists('event')) {
    function event(mixed $event, array $payload = [], bool $halt = false): mixed
    {
        /** @var EventDispatcher $dispatcher */
        $dispatcher = app(EventDispatcher::class);
        return $dispatcher->dispatch($event, $payload, $halt);
    }
}

if (! function_exists('dispatch')) {
    function dispatch(mixed $job): mixed
    {
        $bus = app(\Walu\Core\Bus\Dispatcher::class);
        return $bus->dispatch($job);
    }
}

if (! function_exists('abort')) {
    function abort(int $code, string $message = 'HTTP Error'): never
    {
        throw new \Walu\Core\Exceptions\HttpException($message, $code);
    }
}

if (! function_exists('abort_if')) {
    function abort_if(bool $condition, int $code, string $message = 'HTTP Error'): void
    {
        if ($condition) {
            abort($code, $message);
        }
    }
}

if (! function_exists('abort_unless')) {
    function abort_unless(bool $condition, int $code, string $message = 'HTTP Error'): void
    {
        if (! $condition) {
            abort($code, $message);
        }
    }
}

if (! function_exists('blank')) {
    function blank(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }
        if (is_string($value)) {
            return trim($value) === '';
        }
        if (is_array($value)) {
            return $value === [];
        }
        return false;
    }
}

if (! function_exists('filled')) {
    function filled(mixed $value): bool
    {
        return ! blank($value);
    }
}

if (! function_exists('class_basename')) {
    function class_basename(object|string $class): string
    {
        $class = is_object($class) ? $class::class : $class;
        return basename(str_replace('\\', '/', $class));
    }
}

if (! function_exists('data_set')) {
    function data_set(array|object &$target, string|int|null $key, mixed $value, bool $overwrite = true): mixed
    {
        if ($key === null) {
            $target = $value;
            return $target;
        }

        $segments = explode('.', (string) $key);
        $current = &$target;

        foreach ($segments as $segment) {
            if (is_array($current)) {
                if (! array_key_exists($segment, $current)) {
                    $current[$segment] = [];
                }
                $current = &$current[$segment];
                continue;
            }

            if (is_object($current)) {
                if (! isset($current->{$segment})) {
                    $current->{$segment} = [];
                }
                $current = &$current->{$segment};
            }
        }

        if ($overwrite || $current === [] || $current === null) {
            $current = $value;
        }

        return $target;
    }
}

if (! function_exists('data_fill')) {
    function data_fill(array|object &$target, string|int|null $key, mixed $value): mixed
    {
        return data_set($target, $key, $value, false);
    }
}

if (! function_exists('data_forget')) {
    function data_forget(array|object &$target, string|int|null $key): void
    {
        if ($key === null) {
            return;
        }

        $segments = explode('.', (string) $key);
        $last = end($segments);
        $current = &$target;

        foreach ($segments as $segment) {
            if (is_array($current)) {
                if (! array_key_exists($segment, $current)) {
                    return;
                }
                if ($segment === $last) {
                    unset($current[$segment]);
                    return;
                }
                $current = &$current[$segment];
                continue;
            }

            if (is_object($current)) {
                if (! isset($current->{$segment})) {
                    return;
                }
                if ($segment === $last) {
                    unset($current->{$segment});
                    return;
                }
                $current = &$current->{$segment};
            }
        }
    }
}

if (! function_exists('tap')) {
    function tap(mixed $value, ?callable $callback = null): mixed
    {
        if ($callback) {
            $callback($value);
        }
        return $value;
    }
}

if (! function_exists('retry')) {
    function retry(int $times, callable $callback, int $sleepMilliseconds = 0, ?callable $when = null): mixed
    {
        beginning:
        try {
            return $callback();
        } catch (\Throwable $e) {
            $times--;
            if ($times <= 0 || ($when && ! $when($e))) {
                throw $e;
            }
            if ($sleepMilliseconds > 0) {
                usleep($sleepMilliseconds * 1000);
            }
            goto beginning;
        }
    }
}

if (! function_exists('throw_if')) {
    function throw_if(bool $condition, \Throwable|string $exception = 'Exception', mixed ...$parameters): void
    {
        if (! $condition) {
            return;
        }

        if ($exception instanceof \Throwable) {
            throw $exception;
        }

        throw new $exception(...$parameters);
    }
}

if (! function_exists('throw_unless')) {
    function throw_unless(bool $condition, \Throwable|string $exception = 'Exception', mixed ...$parameters): void
    {
        if ($condition) {
            return;
        }

        if ($exception instanceof \Throwable) {
            throw $exception;
        }

        throw new $exception(...$parameters);
    }
}

if (! function_exists('optional')) {
    function optional(mixed $value, ?callable $callback = null): mixed
    {
        if (class_exists(\Illuminate\Support\Optional::class)) {
            $optional = new \Illuminate\Support\Optional($value);
        } else {
            $optional = new \Walu\Support\Optional($value);
        }
        if ($callback) {
            return $callback($optional);
        }
        return $optional;
    }
}

if (! function_exists('now')) {
    function now(?\DateTimeZone $tz = null): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', $tz);
    }
}

if (! function_exists('today')) {
    function today(?\DateTimeZone $tz = null): \DateTimeImmutable
    {
        return (new \DateTimeImmutable('now', $tz))->setTime(0, 0, 0);
    }
}

if (! function_exists('url')) {
    function url(string $path = '/', bool $secure = false): string
    {
        /** @var UrlGenerator $generator */
        $generator = app(UrlGenerator::class);
        return $generator->to($path, $secure);
    }
}

if (! function_exists('route')) {
    function route(string $name, array $parameters = [], bool $absolute = true): string
    {
        /** @var UrlGenerator $generator */
        $generator = app(UrlGenerator::class);
        return $generator->route($name, $parameters, $absolute);
    }
}

if (! function_exists('asset')) {
    function asset(string $path, bool $secure = false): string
    {
        /** @var UrlGenerator $generator */
        $generator = app(UrlGenerator::class);
        return $generator->asset($path, $secure);
    }
}

if (! function_exists('secure_asset')) {
    function secure_asset(string $path): string
    {
        return asset($path, true);
    }
}

if (! function_exists('secure_url')) {
    function secure_url(string $path): string
    {
        return url($path, true);
    }
}

if (! function_exists('old')) {
    function old(?string $key = null, mixed $default = null): mixed
    {
        $data = session()->get('_old_input', []);
        if ($key === null) {
            return $data;
        }
        return $data[$key] ?? $default;
    }
}

if (! function_exists('errors')) {
    function errors(): MessageBag
    {
        $data = session()->get('_errors', []);
        return new MessageBag(is_array($data) ? $data : []);
    }
}

if (! function_exists('csrf_token')) {
    function csrf_token(): string
    {
        $token = session()->get('_csrf_token');
        if (! is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(16));
            session()->put('_csrf_token', $token);
        }
        return $token;
    }
}

if (! function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
    }
}

if (! function_exists('method_field')) {
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
    }
}

if (! function_exists('bcrypt')) {
    function bcrypt(#[\SensitiveParameter] string $value, array $options = []): string
    {
        /** @var Hasher $hasher */
        $hasher = app(Hasher::class);
        return $hasher->make($value, $options);
    }
}

if (! function_exists('validator')) {
    function validator(array $data = [], array $rules = [], array $messages = [], array $attributes = []): \Walu\Core\Validation\Validator
    {
        /** @var ValidationFactory $factory */
        $factory = app(ValidationFactory::class);
        return $factory->make($data, $rules, $messages, $attributes);
    }
}

if (! function_exists('storage')) {
    function storage(?string $disk = null): FilesystemManager|\Illuminate\Contracts\Filesystem\Filesystem
    {
        /** @var FilesystemManager $manager */
        $manager = app(FilesystemManager::class);
        return $disk ? $manager->disk($disk) : $manager;
    }
}

if (! function_exists('file_manager')) {
    function file_manager(): FileManager
    {
        return app(FileManager::class);
    }
}

if (! function_exists('trans')) {
    function trans(string $key, array $replace = [], ?string $locale = null): mixed
    {
        /** @var Translator $translator */
        $translator = app(Translator::class);
        return $translator->get($key, $replace, $locale);
    }
}

if (! function_exists('__')) {
    function __(string $key, array $replace = [], ?string $locale = null): mixed
    {
        return trans($key, $replace, $locale);
    }
}

if (! function_exists('trans_choice')) {
    function trans_choice(string $key, int|float $number, array $replace = [], ?string $locale = null): string
    {
        /** @var Translator $translator */
        $translator = app(Translator::class);
        return $translator->choice($key, $number, $replace, $locale);
    }
}

if (! function_exists('gate')) {
    function gate(): Gate
    {
        return app(Gate::class);
    }
}

if (! function_exists('encrypt')) {
    function encrypt(#[\SensitiveParameter] mixed $value): string
    {
        /** @var Encrypter $encrypter */
        $encrypter = app(Encrypter::class);
        return $encrypter->encrypt($value, true);
    }
}

if (! function_exists('decrypt')) {
    function decrypt(string $payload): mixed
    {
        /** @var Encrypter $encrypter */
        $encrypter = app(Encrypter::class);
        return $encrypter->decrypt($payload, true);
    }
}

if (! function_exists('artisan')) {
    function artisan(string $command, array $parameters = []): int
    {
        $artisan = app(\Walu\Core\Console\Artisan::class);
        return $artisan->call($command, $parameters);
    }
}
