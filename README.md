# Technical Library

A framework-free PHP web application for cataloguing technical books and organizing them by category.

## Overview

Technical Library solves a cataloguing problem: librarians and content managers need a clean way to store technical books with cover images and PDF files, group them into categories, and let readers browse them. Users register and log in; authenticated editors add and remove books and categories. The workflow is simple — an editor uploads a book with its cover and assigns a category, and readers browse a paginated, category-filterable listing from the homepage. Originally a procedural PHP prototype, the codebase was fully re-architected into a layered application built on PHP 8.1 with no framework.

## Highlights

- **Framework-free PHP architecture** — a custom router, middleware pipeline, and dependency injection wiring in the front controller
- **Layered clean architecture** — controllers, services, validators, repositories, and immutable DTOs with strict dependency direction
- **Repository pattern** — all data access via PDO prepared statements; no raw SQL string interpolation
- **Secure authentication** — bcrypt hashing (cost 12), session regeneration, and route-level `AuthMiddleware` guards
- **Validated file uploads** — extension whitelist, size limits, unique filenames, and disk cleanup on delete
- **XSS-safe templating** — all output escaped via `htmlspecialchars()` with flash-message feedback
- **Automated tests** — PHPUnit unit and feature suites covering infrastructure and CRUD flows
- **Defensive database design** — foreign keys with `ON DELETE CASCADE` and unique constraints

## Architecture

- Modular monolithic style with a front controller (`public/index.php`) acting as the composition root
- Router resolves `{param}` routes and runs a middleware chain before dispatch
- Controllers are thin: validate → delegate → respond, with no SQL or business logic
- Service layer encapsulates auth and file-upload business rules
- Repository layer isolates PDO access and hydrates DTOs from query rows
- Models are immutable, using typed `readonly` properties
- Views are layout-based templates with escaped output and no embedded logic
- All dependencies are constructor-injected, keeping every class traceable and testable

## Core Features

- Book management — create, browse, filter by category, and delete, with file and cover uploads
- Category management with per-category book counts
- Paginated book listing that preserves the active category filter
- Registration, login, logout, and session-based authorization
- Responsive, card-based UI with a consistent design language

## Technology Stack

| Category | Technology |
|----------|------------|
| Backend | PHP 8.1+ (custom, framework-free) |
| Frontend | HTML5, CSS3 (Flexbox), vanilla JavaScript |
| Database | MySQL 8 / MariaDB via PDO |
| Authentication | bcrypt + native PHP sessions |
| Infrastructure | Apache or PHP built-in server, `.env` config |
| Libraries | vlucas/phpdotenv, PHPUnit 10 |

## Engineering Focus

This project demonstrates applied software-engineering fundamentals rather than framework familiarity: clean layered architecture, dependency injection, the repository pattern, immutable domain models, and disciplined security practices — prepared statements, bcrypt hashing, session hardening, output escaping, and upload validation. It pairs pragmatic simplicity with a structure that is straightforward to extend and test.

## Project Structure

- `public/` — front controller, assets, and uploaded files (web root)
- `src/` — controllers, services, validators, repositories, models, middleware, router, and HTTP/session abstractions
- `views/` — layout and page templates
- `tests/` — PHPUnit unit and feature suites
- `config/` — environment-driven configuration
- `migrations/` — schema and migration runner
- `legacy/` — original procedural prototype, preserved for reference

## Quick Start

```bash
composer install
cp .env.example .env       # configure database credentials
php migrations/migrate.php
php -S localhost:8080 -t public
```

Run tests with `./vendor/bin/phpunit`.

## Repository Summary

Framework-free PHP 8.1+ web app for cataloguing technical books by category, with MySQL/PDO, secure auth and PHPUnit tests.
