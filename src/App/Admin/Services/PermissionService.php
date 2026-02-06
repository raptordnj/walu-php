<?php

declare(strict_types=1);

namespace App\Admin\Services;

use App\Admin\Repositories\PermissionRepository;
use App\Models\Permission;

final class PermissionService
{
    public function __construct(private PermissionRepository $permissions)
    {
    }

    /**
     * @return array<int, Permission>
     */
    public function list(): array
    {
        return $this->permissions->all();
    }

    public function find(int|string $id): ?Permission
    {
        return $this->permissions->find($id);
    }

    public function create(array $data): Permission
    {
        return $this->permissions->create($data);
    }

    public function update(Permission $permission, array $data): Permission
    {
        return $this->permissions->update($permission, $data);
    }

    public function delete(Permission $permission): void
    {
        $this->permissions->delete($permission);
    }
}
