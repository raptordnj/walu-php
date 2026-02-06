<?php

declare(strict_types=1);

namespace App\Admin\Services;

use App\Admin\Repositories\RoleRepository;
use App\Models\Role;

final class RoleService
{
    public function __construct(private RoleRepository $roles)
    {
    }

    /**
     * @return array<int, Role>
     */
    public function list(): array
    {
        return $this->roles->all();
    }

    public function find(int|string $id): ?Role
    {
        return $this->roles->find($id);
    }

    public function create(array $data): Role
    {
        $permissions = $data['permissions'] ?? [];
        unset($data['permissions']);

        $role = $this->roles->create($data);

        if (is_array($permissions) && $permissions !== []) {
            $this->roles->syncPermissions($role, $permissions);
        }

        return $role;
    }

    public function update(Role $role, array $data): Role
    {
        $permissions = $data['permissions'] ?? null;
        unset($data['permissions']);

        $role = $this->roles->update($role, $data);

        if (is_array($permissions)) {
            $this->roles->syncPermissions($role, $permissions);
        }

        return $role;
    }

    public function delete(Role $role): void
    {
        $this->roles->delete($role);
    }
}
