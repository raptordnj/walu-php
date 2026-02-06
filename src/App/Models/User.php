<?php

declare(strict_types=1);

namespace App\Models;

use Walu\Core\EloquentModel;
use Walu\Core\Auth\Concerns\HasRoles;
use Walu\Core\Auth\Concerns\HasPermissions;

final class User extends EloquentModel
{
    use HasRoles;
    use HasPermissions;

    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
}
