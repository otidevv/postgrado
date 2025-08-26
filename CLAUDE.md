# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application running on Windows with Apache server. The project uses SQLite as the default database and includes Tailwind CSS for styling with Vite for asset bundling.

## Development Commands

### Backend (PHP/Laravel)
- **Start development server**: `php artisan serve`
- **Run all tests**: `composer test` or `php artisan test`
- **Run specific test**: `php artisan test --filter TestName`
- **Run unit tests only**: `php artisan test --testsuite=Unit`
- **Run feature tests only**: `php artisan test --testsuite=Feature`
- **Code formatting**: `./vendor/bin/pint` (Laravel Pint for PHP code style)
- **Clear all caches**: `php artisan optimize:clear`
- **Run migrations**: `php artisan migrate`
- **Rollback migrations**: `php artisan migrate:rollback`
- **Interactive shell**: `php artisan tinker`
- **Queue worker**: `php artisan queue:listen --tries=1`
- **View logs**: `php artisan pail`

### Frontend (JavaScript/Vite)
- **Install dependencies**: `npm install`
- **Development build with watch**: `npm run dev`
- **Production build**: `npm run build`

### Combined Development
- **Start all services**: `composer dev` (runs server, queue, logs, and vite concurrently)

## Architecture

### Laravel MVC Structure
- **Controllers**: `app/Http/Controllers/` - Handle HTTP requests and responses
- **Models**: `app/Models/` - Eloquent ORM models representing database tables
- **Views**: `resources/views/` - Blade templates for rendering HTML
- **Routes**: 
  - `routes/web.php` - Web routes for browser requests
  - `routes/console.php` - Artisan console commands
- **Migrations**: `database/migrations/` - Database schema definitions
- **Seeders**: `database/seeders/` - Database seeding classes
- **Factories**: `database/factories/` - Model factories for testing

### Configuration
- **Environment**: `.env` file (copy from `.env.example` if missing)
- **Database**: SQLite by default (`database/database.sqlite`)
- **Config files**: `config/` directory contains all application configuration
- **Service Providers**: `app/Providers/` - Bootstrap application services

### Asset Management
- **Vite config**: `vite.config.js` - Bundler configuration
- **Tailwind CSS**: Version 4 with Vite plugin
- **Resources**: `resources/css/` and `resources/js/` for source assets
- **Public assets**: Compiled assets served from `public/`

### Testing
- **Test structure**: `tests/Unit/` for unit tests, `tests/Feature/` for integration tests
- **Test database**: Uses in-memory SQLite (`:memory:`) during testing
- **Base test class**: `tests/TestCase.php`

## Key Conventions
- Use Eloquent ORM for database interactions
- Follow PSR-4 autoloading standard (App namespace maps to app/ directory)
- Blade template files use `.blade.php` extension
- Database tables use plural snake_case naming
- Models use singular PascalCase naming
- Use Laravel's built-in validation and form request classes
- Leverage Laravel's dependency injection container