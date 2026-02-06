<?php

declare(strict_types=1);

namespace App\Admin\Enums;

enum AdminPermission: string
{
    case ACCESS = 'admin.access';

    case USERS_VIEW = 'admin.users.view';
    case USERS_CREATE = 'admin.users.create';
    case USERS_UPDATE = 'admin.users.update';
    case USERS_DELETE = 'admin.users.delete';

    case ROLES_VIEW = 'admin.roles.view';
    case ROLES_CREATE = 'admin.roles.create';
    case ROLES_UPDATE = 'admin.roles.update';
    case ROLES_DELETE = 'admin.roles.delete';

    case PERMISSIONS_VIEW = 'admin.permissions.view';
    case PERMISSIONS_CREATE = 'admin.permissions.create';
    case PERMISSIONS_UPDATE = 'admin.permissions.update';
    case PERMISSIONS_DELETE = 'admin.permissions.delete';

    case SETTINGS_VIEW = 'admin.settings.view';
    case SETTINGS_UPDATE = 'admin.settings.update';
}
