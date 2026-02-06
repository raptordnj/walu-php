<?php

declare(strict_types=1);

namespace App\Admin\Services;

use App\Admin\Repositories\UserRepository;
use App\Models\User;

final class UserService
{
    public function __construct(private UserRepository $users)
    {
    }

    /**
     * @return array<int, User>
     */
    public function list(): array
    {
        return $this->users->all();
    }

    public function find(int|string $id): ?User
    {
        return $this->users->find($id);
    }

    public function create(array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash((string) $data['password'], PASSWORD_BCRYPT);
        }

        $roles = $data['roles'] ?? [];
        $permissions = $data['permissions'] ?? [];
        unset($data['roles'], $data['permissions']);

        $user = $this->users->create($data);

        if (is_array($roles) && $roles !== []) {
            $this->users->syncRoles($user, $roles);
        }

        if (is_array($permissions) && $permissions !== []) {
            $this->users->syncPermissions($user, $permissions);
        }

        return $user;
    }

    public function update(User $user, array $data): User
    {
        if (isset($data['password']) && $data['password'] !== '') {
            $data['password'] = password_hash((string) $data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }

        $roles = $data['roles'] ?? null;
        $permissions = $data['permissions'] ?? null;
        unset($data['roles'], $data['permissions']);

        $user = $this->users->update($user, $data);

        if (is_array($roles)) {
            $this->users->syncRoles($user, $roles);
        }

        if (is_array($permissions)) {
            $this->users->syncPermissions($user, $permissions);
        }

        return $user;
    }

    public function delete(User $user): void
    {
        $this->users->delete($user);
    }
}
