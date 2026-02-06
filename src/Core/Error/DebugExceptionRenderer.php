<?php

declare(strict_types=1);

namespace Walu\Core\Error;

use Throwable;

final class DebugExceptionRenderer
{
    public function __construct(private string $basePath)
    {
    }

    public function render(Throwable $exception, string $traceId): string
    {
        $exceptions = [];
        for ($e = $exception; $e !== null; $e = $e->getPrevious()) {
            $exceptions[] = $e;
        }

        $first = $exceptions[0];
        $file = $first->getFile();
        $line = $first->getLine();
        $snippet = $this->renderSnippet($file, $line);

        $sections = '';
        foreach ($exceptions as $index => $e) {
            $sections .= $this->renderException($e, $index + 1, count($exceptions));
        }

        $title = $this->escape($first::class);
        $message = $this->escape($first->getMessage());
        $location = $this->escape($this->formatPath($file)) . ':' . $line;

        return <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{$title}</title>
  <style>
    :root { color-scheme: light; }
    body { margin: 0; font-family: "Fira Sans", "Segoe UI", sans-serif; background: #f6f5f3; color: #1c1c1c; }
    .wrap { max-width: 1100px; margin: 0 auto; padding: 32px 24px 80px; }
    .badge { display: inline-block; background: #f0c6b8; color: #7a2a18; padding: 4px 10px; border-radius: 999px; font-size: 12px; letter-spacing: 0.04em; text-transform: uppercase; }
    h1 { margin: 12px 0 6px; font-size: 32px; }
    .message { font-size: 18px; color: #5c534b; margin-bottom: 14px; }
    .meta { font-size: 14px; color: #6b625a; margin-bottom: 20px; }
    .panel { background: #fff; border: 1px solid #e6dfd6; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 8px 30px rgba(30, 30, 30, 0.05); }
    .snippet { background: #151515; color: #e6e6e6; padding: 16px; border-radius: 10px; overflow: auto; font-family: "Fira Code", "SFMono-Regular", monospace; font-size: 13px; }
    .snippet .line { display: flex; gap: 12px; padding: 2px 0; }
    .snippet .num { width: 48px; text-align: right; color: #7a7a7a; }
    .snippet .code { white-space: pre; }
    .snippet .active { background: rgba(199, 92, 60, 0.25); }
    .trace { font-family: "Fira Code", "SFMono-Regular", monospace; font-size: 13px; }
    .trace-item { padding: 12px 0; border-bottom: 1px solid #efe8e0; }
    .trace-item:last-child { border-bottom: none; }
    .trace-location { color: #5c534b; }
    .trace-fn { color: #2b2b2b; font-weight: 600; }
    .trace-file { color: #8a7f74; }
    .small { font-size: 12px; color: #8a7f74; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="badge">Exception</div>
    <h1>{$title}</h1>
    <div class="message">{$message}</div>
    <div class="meta">{$location} • Trace ID {$this->escape($traceId)}</div>

    <div class="panel">
      <div class="small">Source</div>
      {$snippet}
    </div>

    {$sections}
  </div>
</body>
</html>
HTML;
    }

    private function renderException(Throwable $exception, int $index, int $total): string
    {
        $title = $this->escape($exception::class);
        $message = $this->escape($exception->getMessage());
        $trace = $this->renderTrace($exception);
        $header = $total > 1 ? "Exception {$index} of {$total}" : 'Stack trace';

        return <<<HTML
<div class="panel">
  <div class="small">{$header}</div>
  <div class="trace">
    <div class="trace-item">
      <div class="trace-fn">{$title}</div>
      <div class="trace-location">{$message}</div>
    </div>
    {$trace}
  </div>
</div>
HTML;
    }

    private function renderTrace(Throwable $exception): string
    {
        $rows = '';
        foreach ($exception->getTrace() as $frame) {
            $file = $frame['file'] ?? null;
            $line = $frame['line'] ?? null;
            $class = $frame['class'] ?? '';
            $type = $frame['type'] ?? '';
            $function = $frame['function'] ?? '';
            $call = $this->escape($class . $type . $function);

            $location = '';
            if ($file) {
                $path = $this->escape($this->formatPath($file));
                $location = $path . ($line ? ':' . (int) $line : '');
            }

            $rows .= <<<HTML
<div class="trace-item">
  <div class="trace-fn">{$call}</div>
  <div class="trace-file">{$location}</div>
</div>
HTML;
        }

        return $rows;
    }

    private function renderSnippet(string $file, int $line): string
    {
        if (! is_file($file)) {
            return '<div class="snippet"><div class="line"><span class="code">Source not available.</span></div></div>';
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES) ?: [];
        $total = count($lines);
        $start = max(1, $line - 6);
        $end = min($total, $line + 6);

        $rows = '';
        for ($i = $start; $i <= $end; $i++) {
            $code = $this->escape($lines[$i - 1] ?? '');
            $active = $i === $line ? ' active' : '';
            $rows .= '<div class="line' . $active . '"><span class="num">' . $i . '</span><span class="code">' . $code . '</span></div>';
        }

        return '<div class="snippet">' . $rows . '</div>';
    }

    private function formatPath(string $path): string
    {
        $base = rtrim($this->basePath, '/') . '/';
        if (str_starts_with($path, $base)) {
            return './' . substr($path, strlen($base));
        }

        return $path;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
