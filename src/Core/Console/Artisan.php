<?php

declare(strict_types=1);

namespace Walu\Core\Console;

use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

final class Artisan
{
    private string $lastOutput = '';

    public function call(string $command, array $parameters = []): int
    {
        $application = require BASE_PATH . '/bootstrap/console.php';
        $input = new ArrayInput(array_merge(['command' => $command], $parameters));
        $output = new BufferedOutput();

        $code = $application->run($input, $output);
        $this->lastOutput = $output->fetch();

        return $code;
    }

    public function output(): string
    {
        return $this->lastOutput;
    }
}
