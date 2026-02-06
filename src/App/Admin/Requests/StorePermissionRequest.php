<?php

declare(strict_types=1);

namespace App\Admin\Requests;

final class StorePermissionRequest extends AdminRequest
{
    protected function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'slug' => 'required|max:150',
            'guard_name' => 'max:50',
        ];
    }
}
