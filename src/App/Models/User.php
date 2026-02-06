<?php

declare(strict_types=1);

namespace App\Models;

use Walu\Core\EloquentModel;

final class User extends EloquentModel
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password'];
}
