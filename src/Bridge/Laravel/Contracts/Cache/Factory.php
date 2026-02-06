<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Contracts\Cache;

interface Factory
{
    public function store(?string $name = null): Repository;
}
