<?php

declare(strict_types=1);

namespace Walu\Core\View;

interface ViewerInterface
{
    public function render(string $template, array $data = []): string;
}
