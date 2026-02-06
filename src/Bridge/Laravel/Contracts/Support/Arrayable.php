<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Contracts\Support;

interface Arrayable
{
    public function toArray(): array;
}
