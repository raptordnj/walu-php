<?php

declare(strict_types=1);

namespace Walu\Core\View;

final class PhpViewer implements ViewerInterface
{
    /** @var array<string, string> */
    private array $namespaces = [];

    public function __construct(private string $basePath)
    {
    }

    public function addNamespace(string $namespace, string $path): void
    {
        $this->namespaces[$namespace] = rtrim($path, '/');
    }

    public function render(string $template, array $data = []): string
    {
        $path = $this->resolvePath($template);
        if (! is_file($path)) {
            throw new \RuntimeException("View {$template} not found.");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        include $path;
        return ob_get_clean() ?: '';
    }

    private function resolvePath(string $template): string
    {
        $basePath = $this->basePath;
        if (str_contains($template, '::')) {
            [$namespace, $template] = explode('::', $template, 2);
            if (isset($this->namespaces[$namespace])) {
                $basePath = $this->namespaces[$namespace];
            }
        }

        $template = ltrim($template, '/');
        if (! str_ends_with($template, '.php')) {
            $template .= '.php';
        }

        return rtrim($basePath, '/') . '/' . $template;
    }
}
