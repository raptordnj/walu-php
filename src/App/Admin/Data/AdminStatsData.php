<?php

declare(strict_types=1);

namespace App\Admin\Data;

use Spatie\LaravelData\Data;

final class AdminStatsData extends Data
{
    public function __construct(
        public int $users,
        public int $roles,
        public int $permissions,
        public int $posts
    ) {
    }
}
