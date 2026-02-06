<?php

declare(strict_types=1);

namespace App\Admin\Requests;

final class StoreRoleRequest extends AdminRequest
{
    protected function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'slug' => 'required|max:100',
            'guard_name' => 'max:50',
            'permissions' => 'array',
        ];
    }
}
