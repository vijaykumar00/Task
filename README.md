# Task Management API

A Laravel API for managing projects and tasks with Sanctum authentication, queued jobs, events/listeners, validation, authorization middleware, factories, seeders, and feature tests.

## Requirements

- PHP 8.2+
- Composer
- SQLite or another Laravel-supported database

## Deliverables

- `.env.example` is included in the project root
- API routes and controllers only
- Feature tests included

## Setup

1. Install dependencies:

```bash
composer install
```

2. Create the environment file:

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

3. Generate the application key:

```bash
php artisan key:generate
```

4. Configure the database in `.env`.

Default `.env.example` uses SQLite. If you want SQLite, create the database file:

```bash
touch database/database.sqlite
```

On Windows PowerShell:

```powershell
New-Item -ItemType File database\database.sqlite -Force
```

5. Run migrations and seeders:

```bash
php artisan migrate --seed
```

6. Start the API server:

```bash
php artisan serve
```

7. Start the queue worker in a separate terminal:

```bash
php artisan queue:work
```

## Authentication

This project uses Laravel Sanctum with `auth:sanctum` middleware on all API routes.

To test protected routes, authenticate a user and send a Bearer token with requests:

```http
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```

You can generate a token from Tinker if needed:

```bash
php artisan tinker
```

```php
$user = App\Models\User::first();
$user->createToken('api-token')->plainTextToken;
```

## API Endpoints

### Projects

- `GET /api/projects`
- `POST /api/projects`
- `GET /api/projects/{project}`
- `PUT/PATCH /api/projects/{project}`
- `DELETE /api/projects/{project}`

Project report dispatch:

- `GET /api/projects/{project}?report=1`

### Tasks

- `GET /api/tasks`
- `POST /api/tasks`
- `GET /api/tasks/{task}`
- `PUT/PATCH /api/tasks/{task}`
- `DELETE /api/tasks/{task}`

## Queue, Events, and Jobs

- Queue driver: `database`
- Event: `TaskStatusUpdated`
- Queued listener: `SendTaskStatusNotification`
- Queued job: `ProcessTaskReport`

When a task status changes to `completed`, the event is dispatched and the listener logs a notification with `Log::info`.

When `?report=1` is passed to `ProjectController@show`, a queued project task summary job is dispatched.

## Console Command

Cleanup old tasks:

```bash
php artisan tasks:cleanup --days=30
```

Skip confirmation:

```bash
php artisan tasks:cleanup --days=30 --force
```

## Configuration

Task-related config is stored in:

- `config/tasks.php`

Values:

- `priorities`: `low`, `medium`, `high`
- `default_status`: `pending`

## Seed Data

The database seeder creates:

- 2 users
- 3 projects
- 5 to 8 tasks

Run:

```bash
php artisan db:seed
```

## Testing

Run feature and unit tests:

```bash
php vendor/bin/phpunit --testdox
```

Covered scenarios include:

- authenticated user can create a project
- non-owner cannot delete a project
- task creation fails with invalid data
- event dispatch on task completion
- job queueing when requesting a project report
