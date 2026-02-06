<?php

declare(strict_types=1);

namespace App\Admin\Enums;

enum AdminRole: string
{
    case SUPER_ADMIN = 'super-admin';
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case VIEWER = 'viewer';
}
