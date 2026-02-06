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

## Testing
Install dev dependencies:
- `php composer update --dev phpunit/phpunit`

Run tests:
- `php vendor/bin/phpunit`
- or `php composer test`

Test files live in:
- `tests/Unit`

## Configuration
Config files are in `config/*.php`. Environment values come from `.env`.

Key files:
- `config/app.php`
- `config/database.php`
- `config/cache.php`
- `config/filesystems.php`
- `config/hash.php`
- `config/queue.php`
- `config/mail.php`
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

## Admin Panel
The admin panel is a Vue 3 + Pinia + TypeScript SPA mounted at:
- `/admin`

Admin API endpoints live under:
- `/admin/api/*`

Permissions are enforced via middleware:
- `permission:admin.access` (base)
- granular permissions such as `permission:admin.users.view`

Seed default roles/permissions:
- `php walu db:seed`

## Front‑end (Admin)
Admin assets are compiled by Vite:
- Entry: `resources/ts/admin/main.ts`
- Tailwind CSS: `resources/css/admin.css`

Run:
- `yarn dev`

## HTTP Client
The framework wraps Symfony HttpClient with a Laravel‑style API.

Examples:
```php
http()->acceptJson()->get('https://example.com')->json();
http()->withToken('token')->post('https://example.com', ['name' => 'Walu']);
```

Facade:
```php
Http::asJson()->post('https://example.com', ['name' => 'Walu']);
```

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

## Laravel Compatibility Layer
Walu exposes Laravel‑style facades and helpers backed by Symfony components or lightweight adapters.

Available facades (via `config/app.php`):
- `Event`, `Gate`, `Hash`, `Crypt`, `Storage`, `File`, `Queue`, `Bus`, `Mail`, `Notification`, `Validator`, `URL`, `Artisan`, `Lang`, `Cookie`

Selected helpers:
- `event()`, `dispatch()`, `validator()`, `bcrypt()`, `encrypt()`, `decrypt()`
- `url()`, `route()`, `asset()`
- `old()`, `errors()`, `csrf_token()`, `csrf_field()`, `method_field()`

Storage defaults:
- Local disk: `storage/app`
- Public disk: `storage/app/public`

Translations:
- `resources/lang/{locale}/messages.php`

## Front‑end (Vite)
- Entry: `resources/js/app.ts`, `resources/css/app.scss`
- Dev: `yarn dev`
- Build: `yarn build`

## Logs & Errors
Errors go to:
- `storage/logs/app.log`

In dev, errors are also rendered as a detailed exception page.
