<?php

declare(strict_types=1);

namespace Walu\Core;

final class Logger
{
    public function __construct(private string $logFile)
    {
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    private function write(string $level, string $message, array $context = []): void
    {
        $date = date('Y-m-d H:i:s');
        $contextJson = $context ? json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
        $line = "[{$date}] {$level}: {$message}";
        if ($contextJson) {
            $line .= ' ' . $contextJson;
        }
        $line .= PHP_EOL;

        file_put_contents($this->logFile, $line, FILE_APPEND);
    }
}
