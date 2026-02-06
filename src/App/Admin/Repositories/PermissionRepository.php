<?php

declare(strict_types=1);

namespace App\Admin\Repositories;

use App\Models\Permission;

final class PermissionRepository
{
    /**
     * @return array<int, Permission>
     */
    public function all(): array
    {
        return Permission::query()->orderBy('id', 'desc')->get()->all();
    }

    public function find(int|string $id): ?Permission
    {
        return Permission::query()->find($id);
    }

    public function create(array $data): Permission
    {
        return Permission::query()->create($data);
    }

    public function update(Permission $permission, array $data): Permission
    {
        $permission->fill($data);
        $permission->save();
        return $permission;
    }

    public function delete(Permission $permission): void
    {
        $permission->delete();
    }
}
