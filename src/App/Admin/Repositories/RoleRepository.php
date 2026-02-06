<?php

declare(strict_types=1);

namespace App\Admin\Repositories;

use App\Models\Role;

final class RoleRepository
{
    /**
     * @return array<int, Role>
     */
    public function all(): array
    {
        return Role::query()->orderBy('id', 'desc')->get()->all();
    }

    public function find(int|string $id): ?Role
    {
        return Role::query()->find($id);
    }

    public function create(array $data): Role
    {
        return Role::query()->create($data);
    }

    public function update(Role $role, array $data): Role
    {
        $role->fill($data);
        $role->save();
        return $role;
    }

    public function delete(Role $role): void
    {
        $role->delete();
    }

    /**
     * @param array<int, string> $permissions
     */
    public function syncPermissions(Role $role, array $permissions): void
    {
        $ids = \App\Models\Permission::query()
            ->whereIn('slug', $permissions)
            ->pluck('id')
            ->all();

        $role->permissions()->sync($ids);
    }
}
