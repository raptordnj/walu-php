<?php

declare(strict_types=1);

namespace App\Admin\Services;

use App\Admin\Data\AdminStatsData;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;

final class AdminStatsService
{
    public function snapshot(): AdminStatsData
    {
        return new AdminStatsData(
            (int) User::query()->count(),
            (int) Role::query()->count(),
            (int) Permission::query()->count(),
            (int) Post::query()->count()
        );
    }
}
