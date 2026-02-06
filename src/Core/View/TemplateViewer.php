<?php

declare(strict_types=1);

namespace Walu\Core\View;

final class TemplateViewer implements ViewerInterface
{
    private int $renderDepth = 0;
    private array $sections = [];
    private array $sectionStack = [];
    private array $stacks = [];
    private array $pushStack = [];
    private ?string $extends = null;
    /** @var array<string, string> */
    private array $namespaces = [];

    public function __construct(private string $basePath, private string $cachePath)
    {
    }

    public function addNamespace(string $namespace, string $path): void
    {
        $this->namespaces[$namespace] = rtrim($path, '/');
    }

    public function render(string $template, array $data = []): string
    {
        $path = $this->resolvePath($template);
        $compiled = $this->compile($path);

        if ($this->renderDepth === 0) {
            $this->sections = [];
            $this->sectionStack = [];
            $this->stacks = [];
            $this->pushStack = [];
            $this->extends = null;
        }

        $this->renderDepth++;

        $__env = $this;
        extract($data, EXTR_SKIP);

        ob_start();
        include $compiled;
        $output = ob_get_clean() ?: '';

        $this->renderDepth--;

        return $output;
    }

    public function renderPartial(string $template, array $data = []): string
    {
        return $this->render($template, $data);
    }

    public function exists(string $template): bool
    {
        $path = $this->resolvePath($template, false);
        return $path !== '' && is_file($path);
    }

    public function include(string $template, array $data = []): string
    {
        return $this->renderPartial($template, $data);
    }

    public function extend(string $template): void
    {
        $this->extends = $template;
    }

    public function renderExtended(array $data = []): string
    {
        if ($this->extends === null) {
            return '';
        }

        $layout = $this->extends;
        $this->extends = null;

        return $this->render($layout, $data);
    }

    public function startSection(string $name): void
    {
        $this->sectionStack[] = $name;
        ob_start();
    }

    public function stopSection(bool $echo = false): string
    {
        $name = array_pop($this->sectionStack);
        $content = ob_get_clean() ?: '';

        if ($name !== null) {
            if (! array_key_exists($name, $this->sections)) {
                $this->sections[$name] = $content;
            }
        }

        if ($echo) {
            if ($name !== null && array_key_exists($name, $this->sections)) {
                return $this->sections[$name];
            }
            return $content;
        }

        return '';
    }

    public function yieldSection(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }

    public function startPush(string $name): void
    {
        $this->pushStack[] = $name;
        ob_start();
    }

    public function stopPush(): void
    {
        $name = array_pop($this->pushStack);
        $content = ob_get_clean() ?: '';

        if ($name === null) {
            return;
        }

        if (! isset($this->stacks[$name])) {
            $this->stacks[$name] = [];
        }

        $this->stacks[$name][] = $content;
    }

    public function yieldPush(string $name): string
    {
        if (! isset($this->stacks[$name])) {
            return '';
        }

        return implode("\n", $this->stacks[$name]);
    }

    private function resolvePath(string $template, bool $throwOnMissing = true): string
    {
        $basePath = $this->basePath;
        if (str_contains($template, '::')) {
            [$namespace, $template] = explode('::', $template, 2);
            if (isset($this->namespaces[$namespace])) {
                $basePath = $this->namespaces[$namespace];
            }
        }

        $template = ltrim($template, '/');
        $template = str_replace('.', '/', $template);

        $candidates = [];

        if (str_ends_with($template, '.blade.php') || str_ends_with($template, '.tpl')) {
            $candidates[] = $template;
        } else {
            $candidates[] = $template . '.blade.php';
            $candidates[] = $template . '.tpl';
        }

        foreach ($candidates as $candidate) {
            $path = rtrim($basePath, '/') . '/' . $candidate;
            if (is_file($path)) {
                return $path;
            }
        }

        if ($throwOnMissing) {
            throw new \RuntimeException("View {$template} not found.");
        }

        return '';
    }

    private function compile(string $path): string
    {
        if (! is_file($path)) {
            throw new \RuntimeException("View {$path} not found.");
        }

        $cacheFile = rtrim($this->cachePath, '/') . '/' . sha1($path) . '.php';

        $needsCompile = ! is_file($cacheFile) || filemtime($cacheFile) < filemtime($path);
        if ($needsCompile) {
            $contents = file_get_contents($path) ?: '';
            $compiled = $this->compileContents($contents);
            file_put_contents($cacheFile, $compiled);
        }

        return $cacheFile;
    }

    private function compileContents(string $contents): string
    {
        $contents = $this->compileExtends($contents);
        $contents = $this->compileSections($contents);
        $contents = $this->compileStacks($contents);
        $contents = $this->compileIncludes($contents);
        $contents = $this->compileDirectives($contents);
        $contents = $this->compileControlStructures($contents);
        $contents = $this->compilePhpBlocks($contents);
        $contents = $this->compileEchos($contents);
        $contents = $this->compileYield($contents);

        return $contents;
    }

    private function compileExtends(string $contents): string
    {
        if (! preg_match('/@extends\(\s*[\'\"](.+?)[\'\"]\s*\)/', $contents, $match)) {
            return $contents;
        }

        $layout = $match[1];
        $contents = str_replace($match[0], '', $contents);

        $contents .= "\n<?php \$__env->extend('{$layout}'); ?>";
        $contents .= "\n<?php echo \$__env->renderExtended(get_defined_vars()); ?>";

        return $contents;
    }

    private function compileSections(string $contents): string
    {
        $contents = preg_replace_callback(
            '/@section\(\s*[\'\"](.+?)[\'\"]\s*,\s*(.+?)\)/',
            function (array $matches): string {
                $name = $matches[1];
                $value = trim($matches[2]);
                $content = $value;

                if ((str_starts_with($value, "'") && str_ends_with($value, "'")) ||
                    (str_starts_with($value, "\"") && str_ends_with($value, "\""))) {
                    $content = substr($value, 1, -1);
                } else {
                    $content = "<?= {$value} ?>";
                }

                return "<?php \$__env->startSection('{$name}'); ?>{$content}<?php \$__env->stopSection(); ?>";
            },
            $contents
        ) ?? $contents;

        $contents = preg_replace('/@section\(\s*[\'\"](.+?)[\'\"]\s*\)/',
            '<?php $__env->startSection(\'$1\'); ?>',
            $contents
        ) ?? $contents;

        $contents = preg_replace('/@endsection|@stop/', '<?php $__env->stopSection(); ?>', $contents) ?? $contents;
        $contents = preg_replace('/@show/', '<?php echo $__env->stopSection(true); ?>', $contents) ?? $contents;

        return $contents;
    }

    private function compileYield(string $contents): string
    {
        return preg_replace_callback(
            '/@yield\(\s*[\'\"](.+?)[\'\"]\s*(?:,\s*(.+?)\s*)?\)/',
            function (array $matches): string {
                $name = $matches[1];
                $default = $matches[2] ?? "''";
                return "<?= \$__env->yieldSection('{$name}', {$default}) ?>";
            },
            $contents
        ) ?? $contents;
    }

    private function compileStacks(string $contents): string
    {
        $contents = preg_replace('/@push\(\s*[\'\"](.+?)[\'\"]\s*\)/',
            '<?php $__env->startPush(\'$1\'); ?>',
            $contents
        ) ?? $contents;

        $contents = preg_replace('/@endpush/', '<?php $__env->stopPush(); ?>', $contents) ?? $contents;

        $contents = preg_replace('/@stack\(\s*[\'\"](.+?)[\'\"]\s*\)/',
            '<?= $__env->yieldPush(\'$1\') ?>',
            $contents
        ) ?? $contents;

        return $contents;
    }

    private function compileIncludes(string $contents): string
    {
        $contents = preg_replace_callback(
            '/@includeIf\(\s*[\'\"](.+?)[\'\"]\s*(?:,\s*(.+?)\s*)?\)/',
            function (array $matches): string {
                $view = $matches[1];
                $data = $matches[2] ?? '[]';
                return "<?= \$__env->exists('{$view}') ? \$__env->include('{$view}', array_merge(get_defined_vars(), {$data})) : '' ?>";
            },
            $contents
        ) ?? $contents;

        $contents = preg_replace_callback(
            '/@includeWhen\(\s*(.+?)\s*,\s*[\'\"](.+?)[\'\"]\s*(?:,\s*(.+?)\s*)?\)/',
            function (array $matches): string {
                $condition = $matches[1];
                $view = $matches[2];
                $data = $matches[3] ?? '[]';
                return "<?= ({$condition}) ? \$__env->include('{$view}', array_merge(get_defined_vars(), {$data})) : '' ?>";
            },
            $contents
        ) ?? $contents;

        $contents = preg_replace_callback(
            '/@includeUnless\(\s*(.+?)\s*,\s*[\'\"](.+?)[\'\"]\s*(?:,\s*(.+?)\s*)?\)/',
            function (array $matches): string {
                $condition = $matches[1];
                $view = $matches[2];
                $data = $matches[3] ?? '[]';
                return "<?= (!({$condition})) ? \$__env->include('{$view}', array_merge(get_defined_vars(), {$data})) : '' ?>";
            },
            $contents
        ) ?? $contents;

        $contents = preg_replace_callback(
            '/@include\(\s*[\'\"](.+?)[\'\"]\s*(?:,\s*(.+?)\s*)?\)/',
            function (array $matches): string {
                $view = $matches[1];
                $data = $matches[2] ?? '[]';
                return "<?= \$__env->include('{$view}', array_merge(get_defined_vars(), {$data})) ?>";
            },
            $contents
        ) ?? $contents;

        return $contents;
    }

    private function compileDirectives(string $contents): string
    {
        $contents = preg_replace('/@csrf\\b/', '<?= csrf_field() ?>', $contents) ?? $contents;
        $contents = preg_replace('/@method\\(\\s*[\\\'\"](.+?)[\\\'\"]\\s*\\)/', '<?= method_field(\'$1\') ?>', $contents) ?? $contents;
        return $contents;
    }

    private function compileControlStructures(string $contents): string
    {
        $replacements = [
            '/@if\s*\((.*)\)/' => '<?php if ($1): ?>',
            '/@elseif\s*\((.*)\)/' => '<?php elseif ($1): ?>',
            '/@else/' => '<?php else: ?>',
            '/@endif/' => '<?php endif; ?>',
            '/@isset\s*\((.*)\)/' => '<?php if (isset($1)): ?>',
            '/@endisset/' => '<?php endif; ?>',
            '/@empty\s*\((.*)\)/' => '<?php if (empty($1)): ?>',
            '/@endempty/' => '<?php endif; ?>',
            '/@foreach\s*\((.*)\)/' => '<?php foreach ($1): ?>',
            '/@endforeach/' => '<?php endforeach; ?>',
            '/@forelse\s*\((.+)\s+as\s+(.+)\)/' => '<?php if (!empty($1)): foreach ($1 as $2): ?>',
            '/@empty/' => '<?php endforeach; else: ?>',
            '/@endforelse/' => '<?php endif; ?>',
            '/@for\s*\((.*)\)/' => '<?php for ($1): ?>',
            '/@endfor/' => '<?php endfor; ?>',
            '/@while\s*\((.*)\)/' => '<?php while ($1): ?>',
            '/@endwhile/' => '<?php endwhile; ?>',
            '/@switch\s*\((.*)\)/' => '<?php switch ($1): ?>',
            '/@case\s*\((.*)\)/' => '<?php case $1: ?>',
            '/@break/' => '<?php break; ?>',
            '/@default/' => '<?php default: ?>',
            '/@endswitch/' => '<?php endswitch; ?>',
        ];

        return preg_replace(array_keys($replacements), array_values($replacements), $contents) ?? $contents;
    }

    private function compilePhpBlocks(string $contents): string
    {
        $contents = preg_replace('/@php/', '<?php', $contents) ?? $contents;
        $contents = preg_replace('/@endphp/', '?>', $contents) ?? $contents;
        return $contents;
    }

    private function compileEchos(string $contents): string
    {
        $contents = preg_replace('/\{!!\s*(.+?)\s*!!\}/', '<?= $1 ?>', $contents) ?? $contents;
        $contents = preg_replace('/\{\{\s*(.+?)\s*\}\}/', '<?= e($1) ?>', $contents) ?? $contents;
        return $contents;
    }
}
