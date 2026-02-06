<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ApiAuthController;
use App\Controllers\PostController;
use App\Controllers\AdminController;
use App\Controllers\AdminApiController;
use Walu\Core\Router;

$router->caseInsensitive(true);

$router->get('/', [HomeController::class, 'index']);
$router->get('/maintenance', [HomeController::class, 'maintenance']);

$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/register', [AuthController::class, 'showRegister'], ['guest']);
$router->post('/register', [AuthController::class, 'register'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

$router->get('/posts', [PostController::class, 'index']);
$router->get('/posts/create', [PostController::class, 'create']);
$router->post('/posts', [PostController::class, 'store']);

$router->get('/posts/{id:\\d+}', [PostController::class, 'show']);
$router->get('/posts/{id:\\d+}/edit', [PostController::class, 'edit']);
$router->post('/posts/{id:\\d+}', [PostController::class, 'update']);
$router->get('/posts/{id:\\d+}/delete', [PostController::class, 'confirmDelete']);
$router->post('/posts/{id:\\d+}/delete', [PostController::class, 'destroy']);

$router->post('/api/login', [ApiAuthController::class, 'token']);
$router->get('/api/me', [ApiAuthController::class, 'me'], ['auth.api']);
$router->post('/api/logout', [ApiAuthController::class, 'logout'], ['auth.api']);

// Admin API
$router->get('/admin/api/me', [AdminApiController::class, 'me'], ['auth', 'permission:admin.access']);
$router->get('/admin/api/stats', [AdminApiController::class, 'stats'], ['auth', 'permission:admin.access']);
$router->get('/admin/api/users', [AdminApiController::class, 'users'], ['auth', 'permission:admin.users.view']);
$router->post('/admin/api/users', [AdminApiController::class, 'storeUser'], ['auth', 'permission:admin.users.create']);
$router->post('/admin/api/users/{id:\\d+}', [AdminApiController::class, 'updateUser'], ['auth', 'permission:admin.users.update']);
$router->get('/admin/api/roles', [AdminApiController::class, 'roles'], ['auth', 'permission:admin.roles.view']);
$router->post('/admin/api/roles', [AdminApiController::class, 'storeRole'], ['auth', 'permission:admin.roles.create']);
$router->get('/admin/api/permissions', [AdminApiController::class, 'permissions'], ['auth', 'permission:admin.permissions.view']);
$router->post('/admin/api/permissions', [AdminApiController::class, 'storePermission'], ['auth', 'permission:admin.permissions.create']);

// Admin panel
$router->get('/admin', [AdminController::class, 'index'], ['auth', 'permission:admin.access']);
$router->get('/admin/{path:.*}', [AdminController::class, 'index'], ['auth', 'permission:admin.access']);

// Dynamic controller/action fallback
$router->get('/{controller}/{action?}', Router::DYNAMIC_CONTROLLER_ACTION);
