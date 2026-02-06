<?php

declare(strict_types=1);

namespace Walu\Core\Auth\Concerns;

use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function assignRole(string|Role $role): void
    {
        $id = $role instanceof Role ? $role->getKey() : $this->roleIdFromSlug($role);
        if ($id === null) {
            return;
        }

        $this->roles()->syncWithoutDetaching([$id]);
    }

    /**
     * @param array<int, string> $roles
     */
    public function syncRoles(array $roles): void
    {
        $ids = Role::query()
            ->whereIn('slug', $roles)
            ->pluck('id')
            ->all();

        $this->roles()->sync($ids);
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('slug', $role)->exists();
    }

    /**
     * @param array<int, string> $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    private function roleIdFromSlug(string $slug): int|string|null
    {
        return Role::query()->where('slug', $slug)->value('id');
    }
}
