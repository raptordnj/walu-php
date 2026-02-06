<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Walu'),
    'env' => env('APP_ENV', 'local'),
    'debug' => env('APP_DEBUG', true),
    'url' => env('APP_URL', 'http://localhost'),
    'base_path' => env('APP_BASE_PATH', ''),
    'views_path' => BASE_PATH . '/src/App/Views',
    'cache_path' => BASE_PATH . '/storage/cache',
    'log_path' => BASE_PATH . '/storage/logs/app.log',
    'maintenance' => env('APP_MAINTENANCE', false),
    'providers' => [
        // Register package service providers here.
    ],
    'aliases' => [
        'App' => Illuminate\Support\Facades\App::class,
        'Auth' => Illuminate\Support\Facades\Auth::class,
        'Cache' => Illuminate\Support\Facades\Cache::class,
        'Config' => Illuminate\Support\Facades\Config::class,
        'DB' => Illuminate\Support\Facades\DB::class,
        'Log' => Illuminate\Support\Facades\Log::class,
        'Request' => Illuminate\Support\Facades\Request::class,
        'Response' => Illuminate\Support\Facades\Response::class,
        'Route' => Illuminate\Support\Facades\Route::class,
        'Session' => Illuminate\Support\Facades\Session::class,
        'View' => Illuminate\Support\Facades\View::class,
    ],
];
