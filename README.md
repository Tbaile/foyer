# Foyer

Access management for Nethesis events. Attendees get imported from the Eventbrite export, staff checks them in from the desk, walk-ins get added on the spot and sponsors get the data only from who gave consent.

It's a small app, mostly an excuse to try out Laravel with Inertia and Vue, so keep that in mind before expecting anything fancy.

## Prerequisites

- PHP 8.5 and [Composer](https://getcomposer.org/)
- Node.js 26 (the exact version is in `.nvmrc`) with npm
- Docker with Compose, for the local PostgreSQL

## Setup

```shell
composer setup
```

This installs the dependencies, creates `.env` from `.env.example`, starts PostgreSQL with `docker compose`, runs the migrations and builds the frontend. Fill `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding, they're the super-admin account.

For some sample data on a fresh database:

```shell
php artisan migrate:fresh --seed --seeder=DevSeeder
```

Besides the super-admin, you get `admin@example.com` and `staff@example.com`, both with password `password`.

Then start everything with:

```shell
composer dev
```

## Laravel Boost

[Laravel Boost](https://laravel.com/docs/13.x/boost) gives coding agents the project guidelines, the skills and an MCP server with docs search, DB access and logs. It's already a dev dependency, so after `composer setup` you only need to pick your agent:

```shell
php artisan boost:install
```

If your agent doesn't see the `laravel-boost` MCP server, check the [agent setup](https://laravel.com/docs/13.x/boost#set-up-your-agents) or [register it by hand](https://laravel.com/docs/13.x/boost#manually-registering-the-mcp-server).

Guidelines and skills get refreshed on every `composer update`. Beware, project specific rules live in `.ai/`, edit those and not the generated `AGENTS.md` block, otherwise the next update will wipe your changes.
