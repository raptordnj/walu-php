# Walu Framework User Guidelines

This document is for developers using the Walu framework.

## Requirements
- PHP 8.4+
- Composer
- MySQL/PostgreSQL/SQLite (configured via `.env`)
- Node 18+
- Yarn (default) or npm

## Quick Start
1. Install PHP dependencies:
   - `composer install`
2. Install front‑end dependencies:
   - `yarn`
3. Configure `.env`:
   - Copy `.env.example` to `.env` and set DB credentials
4. Run migrations:
   - `php walu migrate`
5. Start Vite dev server:
   - `yarn dev`

## CLI Commands
Run via `php walu`:
- `migrate`
- `migrate:rollback`
- `migrate:status`
- `db:seed`
- `cache:clear`
- `route:list`
- `make:controller`
- `make:model`
- `make:migration`
- `make:seeder`

## Configuration
Config files are in `config/*.php`. Environment values come from `.env`.

Key files:
- `config/app.php`
- `config/database.php`
- `config/cache.php`
- `config/services.php`
- `config/routes.php`
- `config/middleware.php`
- `config/auth.php`
- `config/session.php`

## Views (Blade‑like)
Templates live in `src/App/Views` using `.tpl` or `.blade.php`.

Supported directives:
- `@extends`, `@section`, `@yield`
- `@if`, `@elseif`, `@else`, `@endif`
- `@foreach`, `@endforeach`, `@for`, `@endfor`
- `@include`, `@includeIf`, `@includeWhen`, `@includeUnless`
- `{{ }}` (escaped) and `{!! !!}` (raw)

Clear view cache if you see parse errors:
- `rm -f storage/cache/*.php`

## Database
Eloquent uses the same configuration as the core PDO layer.

Common error:
```
SQLSTATE[42S02]: Base table or view not found
```
Fix: run `php walu migrate`.

## Sessions
Session storage is configured in `config/session.php`.

Supported drivers:
- `file`
- `database`
- `redis`
- `memcached`
- `memcache`

If you use the `database` driver, run migrations to create the `sessions` table:
```
php walu migrate
```

## Front‑end (Vite)
- Entry: `resources/js/app.ts`, `resources/css/app.scss`
- Dev: `yarn dev`
- Build: `yarn build`

## Logs & Errors
Errors go to:
- `storage/logs/app.log`

In dev, errors are also rendered as a detailed exception page.
