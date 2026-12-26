# Laravel Task Management API

## Overview
A RESTful Task Management API built using Laravel 13, Laravel Sanctum, and Laravel API Resources. The frontend uses JavaScript Fetch API to communicate with the backend.

## Features
- User login and logout using Laravel Sanctum API tokens.
- Create, read, update, and delete tasks.
- JSON API responses using TaskResource.
- Frontend integration using JavaScript Fetch API.
- Input validation and HTTP status codes.
- CORS configuration.

## Setup
1. Install dependencies:
   ```bash
   composer install
   ```
2. Configure your database in `.env`.
3. Run migrations:
   ```bash
   php artisan migrate
   ```
4. Start the server:
   ```bash
   php artisan serve
   ```
5. Open `http://127.0.0.1:8000`.

## API Endpoints

All task endpoints require a valid Sanctum token in the Authorization header:

`Authorization: Bearer YOUR_TOKEN`

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/login` | Login and generate token |
| POST | `/api/logout` | Logout and revoke current token |
| GET | `/api/tasks` | Get all tasks |
| POST | `/api/tasks` | Create a task |
| GET | `/api/tasks/{id}` | Get one task |
| PUT | `/api/tasks/{id}` | Update a task |
| DELETE | `/api/tasks/{id}` | Delete a task |

## Request Examples

### Login
`POST /api/login`

```json
{
  "email": "test@example.com",
  "password": "Password@123"
}
```

### Create Task
`POST /api/tasks`

```json
{
  "title": "Complete API Integration",
  "description": "Build and test Laravel REST API",
  "status": "pending"
}
```

### Update Task
`PUT /api/tasks/1`

```json
{
  "status": "completed"
}
```

## Sample Task Response

```json
{
  "data": {
    "id": 1,
    "title": "Complete API Integration",
    "description": "Build and test Laravel REST API",
    "status": "pending"
  }
}
```

## HTTP Status Codes

| Status | Meaning |
|---|---|
| 200 | Request successful |
| 201 | Task created successfully |
| 401 | Unauthenticated or invalid credentials |
| 404 | Task not found |
| 422 | Validation error |

## Technologies
- Laravel 13
- PHP
- MySQL / SQLite (depending on `.env` configuration)
- Laravel Sanctum
- JavaScript Fetch API
- HTML and CSS
