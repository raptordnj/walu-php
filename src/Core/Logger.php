<?php

declare(strict_types=1);

namespace Walu\Core;

final class Logger
{
    public function __construct(private string $logFile)
    {
    }

    public function emergency(string $message, array $context = []): void
    {
        $this->write('EMERGENCY', $message, $context);
    }

    public function alert(string $message, array $context = []): void
    {
        $this->write('ALERT', $message, $context);
    }

    public function critical(string $message, array $context = []): void
    {
        $this->write('CRITICAL', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->write('WARNING', $message, $context);
    }

    public function notice(string $message, array $context = []): void
    {
        $this->write('NOTICE', $message, $context);
    }

    public function info(string $message, array $context = []): void
    {
        $this->write('INFO', $message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->write('DEBUG', $message, $context);
    }

    public function log(string $level, string $message, array $context = []): void
    {
        $this->write(strtoupper($level), $message, $context);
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
