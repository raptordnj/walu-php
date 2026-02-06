<?php

declare(strict_types=1);

namespace Walu\Core\Auth\Concerns;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasPermissions
{
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }

    public function grantPermission(string|Permission $permission): void
    {
        $id = $permission instanceof Permission ? $permission->getKey() : $this->permissionIdFromSlug($permission);
        if ($id === null) {
            return;
        }

        $this->permissions()->syncWithoutDetaching([$id]);
    }

    /**
     * @param array<int, string> $permissions
     */
    public function syncPermissions(array $permissions): void
    {
        $ids = Permission::query()
            ->whereIn('slug', $permissions)
            ->pluck('id')
            ->all();

        $this->permissions()->sync($ids);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->permissions()->where('slug', $permission)->exists()) {
            return true;
        }

        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('slug', $permission);
        })->exists();
    }

    /**
     * @return array<int, string>
     */
    public function allPermissions(): array
    {
        $direct = $this->permissions()->pluck('slug')->all();
        $rolePermissions = Permission::query()
            ->whereHas('roles', function ($query) {
                $query->whereIn('roles.id', $this->roles()->pluck('id')->all());
            })
            ->pluck('slug')
            ->all();

        return array_values(array_unique(array_merge($direct, $rolePermissions)));
    }

    private function permissionIdFromSlug(string $slug): int|string|null
    {
        return Permission::query()->where('slug', $slug)->value('id');
    }
}
