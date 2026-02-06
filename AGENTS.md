# Walu Agents Guide

This file is for automation agents working in this repo. It is not end‑user documentation.

## Operating Principles
- Keep changes minimal and focused.
- Do not edit `vendor/` or generated assets.
- Prefer `rg` for search and `apply_patch` for edits.
- Maintain PHP 8.4+ compatibility.
- Avoid destructive commands (`rm -rf`, `git reset --hard`) unless explicitly requested.

## Project Shape
- Front controller: `public/index.php`
- App bootstrap: `bootstrap/app.php`
- Console bootstrap: `bootstrap/console.php`
- Container: `src/Core/Container.php`
- Router: `src/Core/Router.php`
- Request/Response: `src/Core/Request.php`, `src/Core/Response.php`
- Views: `src/App/Views`, cache in `storage/cache`
- Eloquent base: `src/Core/EloquentModel.php`
- Migrations: `database/migrations`
- Seeders: `database/seeders`

## Safe Checks
- Syntax checks: `php -l <file>`
- Clear template cache: `rm -f storage/cache/*.php`

## Database Notes
- Migrations run via CLI: `php walu migrate`
- Errors like `Base table or view not found` mean migrations haven’t run.

## When Updating Core
- Keep `Container::make()` consistent with Symfony DI usage.
- Ensure controllers can be constructed with dependencies.
- Keep template compiler compatible with Blade‑style directives.

