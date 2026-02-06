<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Admin\Data\AdminStatsData;
use App\Admin\Data\PermissionData;
use App\Admin\Data\RoleData;
use App\Admin\Data\UserData;
use App\Admin\Requests\StorePermissionRequest;
use App\Admin\Requests\StoreRoleRequest;
use App\Admin\Requests\StoreUserRequest;
use App\Admin\Requests\UpdateUserRequest;
use App\Admin\Services\AdminStatsService;
use App\Admin\Services\PermissionService;
use App\Admin\Services\RoleService;
use App\Admin\Services\UserService;
use Walu\Core\Auth\Sentinel;
use Walu\Core\Controller;
use Walu\Core\Request;
use Walu\Core\Response;
use Walu\Core\View;

final class AdminApiController extends Controller
{
    public function __construct(
        Request $request,
        View $view,
        private Sentinel $sentinel,
        private UserService $users,
        private RoleService $roles,
        private PermissionService $permissions,
        private AdminStatsService $stats
    ) {
        parent::__construct($request, $view);
    }

    public function me(): Response
    {
        $userId = $this->sentinel->userId();
        if ($userId === null) {
            return Response::json(['message' => 'Unauthenticated.'], 401);
        }

        $user = $this->users->find($userId);
        if (! $user) {
            return Response::json(['message' => 'User not found.'], 404);
        }

        return Response::json([
            'user' => UserData::fromModel($user)->toArray(),
            'roles' => $user->roles()->pluck('slug')->all(),
            'permissions' => $user->allPermissions(),
        ]);
    }

    public function stats(): Response
    {
        $data = $this->stats->snapshot();
        return Response::json(['stats' => $data->toArray()]);
    }

    public function users(): Response
    {
        $users = $this->users->list();
        $payload = array_map(static fn ($user) => UserData::fromModel($user)->toArray(), $users);

        return Response::json(['users' => $payload]);
    }

    public function storeUser(): Response
    {
        $request = new StoreUserRequest($this->request);
        if (! $request->validate()) {
            return Response::json(['errors' => $request->errors()], 422);
        }

        $user = $this->users->create($request->data());

        return Response::json(['user' => UserData::fromModel($user)->toArray()], 201);
    }

    public function updateUser(string $id): Response
    {
        $user = $this->users->find($id);
        if (! $user) {
            return Response::json(['message' => 'User not found.'], 404);
        }

        $request = new UpdateUserRequest($this->request);
        if (! $request->validate()) {
            return Response::json(['errors' => $request->errors()], 422);
        }

        $user = $this->users->update($user, $request->data());

        return Response::json(['user' => UserData::fromModel($user)->toArray()]);
    }

    public function roles(): Response
    {
        $roles = $this->roles->list();
        $payload = array_map(static fn ($role) => RoleData::fromModel($role)->toArray(), $roles);

        return Response::json(['roles' => $payload]);
    }

    public function storeRole(): Response
    {
        $request = new StoreRoleRequest($this->request);
        if (! $request->validate()) {
            return Response::json(['errors' => $request->errors()], 422);
        }

        $data = $request->data();
        $data['guard_name'] = $data['guard_name'] ?? 'web';

        $role = $this->roles->create($data);

        return Response::json(['role' => RoleData::fromModel($role)->toArray()], 201);
    }

    public function permissions(): Response
    {
        $permissions = $this->permissions->list();
        $payload = array_map(static fn ($permission) => PermissionData::fromModel($permission)->toArray(), $permissions);

        return Response::json(['permissions' => $payload]);
    }

    public function storePermission(): Response
    {
        $request = new StorePermissionRequest($this->request);
        if (! $request->validate()) {
            return Response::json(['errors' => $request->errors()], 422);
        }

        $data = $request->data();
        $data['guard_name'] = $data['guard_name'] ?? 'web';

        $permission = $this->permissions->create($data);

        return Response::json(['permission' => PermissionData::fromModel($permission)->toArray()], 201);
    }
}
