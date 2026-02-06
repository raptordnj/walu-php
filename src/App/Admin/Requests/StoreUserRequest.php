<?php

declare(strict_types=1);

namespace App\Admin\Requests;

final class StoreUserRequest extends AdminRequest
{
    protected function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6',
            'roles' => 'array',
            'permissions' => 'array',
        ];
    }
}
