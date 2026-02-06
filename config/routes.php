<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ApiAuthController;
use App\Controllers\PostController;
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

// Dynamic controller/action fallback
$router->get('/{controller}/{action?}', Router::DYNAMIC_CONTROLLER_ACTION);
