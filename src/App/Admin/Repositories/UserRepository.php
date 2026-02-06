<?php

declare(strict_types=1);

namespace App\Admin\Repositories;

use App\Models\User;

final class UserRepository
{
    /**
     * @return array<int, User>
     */
    public function all(): array
    {
        return User::query()->orderBy('id', 'desc')->get()->all();
    }

    public function find(int|string $id): ?User
    {
        return User::query()->find($id);
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();
        return $user;
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    /**
     * @param array<int, string> $roles
     */
    public function syncRoles(User $user, array $roles): void
    {
        $user->syncRoles($roles);
    }

    /**
     * @param array<int, string> $permissions
     */
    public function syncPermissions(User $user, array $permissions): void
    {
        $user->syncPermissions($permissions);
    }
}
