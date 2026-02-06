<?php

declare(strict_types=1);

namespace Walu\Core;

use Walu\Core\View\PhpViewer;
use Walu\Core\View\TemplateViewer;

final class View
{
    private array $shared = [];
    private array $composers = [];
    /** @var array<string, string> */
    private array $namespaces = [];

    public function __construct(
        private PhpViewer $phpViewer,
        private TemplateViewer $templateViewer
    ) {
    }

    public function render(string $template, array $data = []): string
    {
        $data = array_merge($this->shared, $data);
        $data = $this->applyComposers($template, $data);

        if (str_ends_with($template, '.php') && ! str_ends_with($template, '.blade.php')) {
            return $this->phpViewer->render($template, $data);
        }

        return $this->templateViewer->render($template, $data);
    }

    public function share(array|string $key, mixed $value = null): void
    {
        if (is_array($key)) {
            $this->shared = array_merge($this->shared, $key);
            return;
        }

        $this->shared[$key] = $value;
    }

    public function addNamespace(string $namespace, string $path): void
    {
        $this->namespaces[$namespace] = rtrim($path, '/');
        $this->phpViewer->addNamespace($namespace, $path);
        $this->templateViewer->addNamespace($namespace, $path);
    }

    public function replaceNamespace(string $namespace, string $path): void
    {
        $this->addNamespace($namespace, $path);
    }

    public function composer(string $pattern, callable $callback): void
    {
        $this->composers[$pattern][] = $callback;
    }

    private function applyComposers(string $template, array $data): array
    {
        foreach ($this->composers as $pattern => $callbacks) {
            if (! $this->patternMatches($pattern, $template)) {
                continue;
            }

            foreach ($callbacks as $callback) {
                $result = $callback($template, $data, $this);
                if (is_array($result)) {
                    $data = array_merge($data, $result);
                }
            }
        }

        return $data;
    }

    private function patternMatches(string $pattern, string $template): bool
    {
        if ($pattern === $template) {
            return true;
        }

        if (str_contains($pattern, '*')) {
            $regex = '#^' . str_replace('\*', '.*', preg_quote($pattern, '#')) . '$#';
            return (bool) preg_match($regex, $template);
        }

        return false;
    }
}
