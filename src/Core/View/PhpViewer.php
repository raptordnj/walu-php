<?php

declare(strict_types=1);

namespace Walu\Core\View;

final class PhpViewer implements ViewerInterface
{
    public function __construct(private string $basePath)
    {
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
        $template = ltrim($template, '/');
        if (! str_ends_with($template, '.php')) {
            $template .= '.php';
        }

        return rtrim($this->basePath, '/') . '/' . $template;
    }
}
