# Walu PHP Framework

A minimal MVC framework inspired by Laravel naming conventions, with routing, DI, middleware, templates, and CRUD.
Uses Symfony components for Console, HttpFoundation, Routing, DependencyInjection, Dotenv, Cache, and VarDumper.

## Quick start

1. Install dependencies (PHP 8.4+): `php composer install` (local composer).
2. Copy `.env.example` to `.env` and set database credentials.
3. Point your web server document root to `public/`.
3. Create a `posts` table:

```sql
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT NOT NULL
);
```

## Database drivers

Set `DB_DRIVER` to `mysql`, `sqlite`, or `pgsql` (postgres). Update `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` accordingly.

## Eloquent + Query Builder

Eloquent is enabled via `illuminate/database`. You can use the query builder:

```
$users = db()->table('users')->where('email', 'like', '%@example.com')->get();
```

Or extend `Walu\Core\EloquentModel` in your models:

```
use Walu\Core\EloquentModel;

final class Post extends EloquentModel
{
    protected $table = 'posts';
    protected $fillable = ['title', 'body'];
    public $timestamps = false;
}
```

## Cache drivers

Set `CACHE_DRIVER` to `file`, `redis`, `memcached`, or `memcache`. Configure host/ports in `.env`.

Example:

```
cache()->put('greeting', 'hello', 60);
$value = cache('greeting');
```

## Routes

Routes are defined in `config/routes.php` using `$router->get`, `$router->post`, etc.

## Auth + API Tokens

Run migrations to create the `users` and `personal_access_tokens` tables:

```
php walu migrate
```

Web auth routes:

- `GET /login`, `POST /login`
- `GET /register`, `POST /register`
- `POST /logout`

API token routes:

- `POST /api/login` (returns bearer token)
- `GET /api/me` (requires token)
- `POST /api/logout` (requires token)

Attach the bearer token:

```
Authorization: Bearer <token>
```

## Frontend (Vite + React + Vue3 + TS + SCSS)

Install frontend deps:

```
yarn install
# or
npm install
```

Run dev server:

```
yarn dev
# or
npm run dev
```

Build assets:

```
yarn build
# or
npm run build
```

The layout automatically loads Vite assets via the `vite()` helper.

## Console

Run commands with:

```
php walu list
php walu make:controller PostController
php walu make:model Post
php walu make:migration create_posts_table
php walu make:seeder UserSeeder
php walu migrate
php walu migrate:status
php walu migrate:rollback --step=1
php walu db:seed
php walu db:seed --class=UserSeeder
php walu route:list
php walu cache:clear --store=redis
```

## Laravel compatibility

Walu ships a lightweight Illuminate compatibility layer (container contracts, facades, service providers).
Register package providers in `config/app.php` under `providers` and add facade aliases under `aliases`.

## Views

Templates live in `src/App/Views` with `.tpl` or `.blade.php` files. Supported directives:
`@extends`, `@section`, `@yield`, `@show`, `@include`, `@includeIf`, `@includeWhen`, `@includeUnless`,
`@if`, `@elseif`, `@else`, `@endif`, `@foreach`, `@forelse`, `@empty`, `@endforelse`, `@for`, `@while`,
`@switch`, `@case`, `@default`, `@endswitch`, `@push`, `@stack`, `@php`, plus `{{ }}` and `{!! !!}`.

Share global data:

```
view()->share('appName', 'Walu');
```

View composers:

```
view()->composer('posts.*', function ($template, $data) {
    return ['sidebar' => 'Post menu'];
});
```

## Faker

Use the built-in faker helper:

```
$faker = faker();
$name = $faker->name();
$email = $faker->email();
$sentence = $faker->sentence(6);
```

For full Laravel‑style data sets, install `fakerphp/faker` (optional). The helper will auto‑use it if present.

## Middleware

Aliases and global middleware are defined in `config/middleware.php`.
