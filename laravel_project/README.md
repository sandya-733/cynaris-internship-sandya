# Laravel Internship Project

## Week 3 - Day 4: Database Integration

### Database Migrations

Created two database migrations:

- Posts table
- Comments table

The Comments table contains a foreign key `post_id` referencing the Posts table. Associated comments are automatically deleted when a post is deleted.

### Eloquent Relationships

- Post model uses `hasMany()` to retrieve multiple comments.
- Comment model uses `belongsTo()` to retrieve its associated post.

### Database Seeding

Used Laravel Factories and Seeders to generate sample data.

- 20 fake posts
- 40 fake comments
- 2 comments per post

### Eloquent Query Examples

**1. Filtering with where():**

```php
Post::where('title', 'like', '%Laravel%')->get();
```

**2. Sorting with orderBy():**

```php
Post::orderBy('created_at', 'desc')->get();
```

**3. Eager loading with with():**

```php
Post::with('comments')->get();
```

**4. Combining queries:**

```php
Post::with('comments')
    ->where('title', 'like', '%Laravel%')
    ->orderBy('created_at', 'desc')
    ->get();
```

### Technologies Used

- Laravel
- PHP
- SQLite
- Eloquent ORM
- Laravel Factories and Seeders

---

## Week 4 - Day 1: Authentication

### Features Implemented

- Installed and configured Laravel Breeze.
- Implemented user registration, login and logout.
- Added a custom phone number field during registration.
- Implemented Remember Me functionality.
- Enabled email verification using `EmailVerificationRequest`.
- Implemented password reset functionality.
- Protected Student, Blog and Profile routes using authentication middleware.

### Technologies Used

- Laravel Breeze
- Laravel Authentication
- Email Verification
- Middleware

---

## Week 4 - Day 2: API Integration

### Overview

Implemented RESTful APIs using Laravel and consumed them through a frontend using JavaScript Fetch API.

### API Endpoints

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint        | Description            | Authentication |
| ------ | --------------- | ---------------------- | -------------- |
| GET    | `/posts`        | Retrieve all posts     | Not required   |
| GET    | `/posts/{post}` | Retrieve a single post | Not required   |
| POST   | `/posts`        | Create a post          | Required       |
| PUT    | `/posts/{post}` | Update a post          | Required       |
| DELETE | `/posts/{post}` | Delete a post          | Required       |

### Authentication Endpoints

| Method | Endpoint  | Description                              |
| ------ | --------- | ---------------------------------------- |
| POST   | `/login`  | Authenticate user and generate API token |
| POST   | `/logout` | Revoke current API token                 |

### API Resource

Created `PostResource.php` to format post data into JSON responses.

Example response:

```json
{
    "id": 1,
    "title": "Learning Laravel",
    "body": "Introduction to Laravel REST APIs",
    "created_at": "2026-12-23T10:00:00.000000Z",
    "updated_at": "2026-12-23T10:00:00.000000Z"
}
```

### API Request Examples

**Create a Post**

POST `/api/posts`

```json
{
    "title": "Learning Laravel API",
    "body": "Building RESTful APIs with Laravel."
}
```

**Update a Post**

PUT `/api/posts/1`

```json
{
    "title": "Updated Laravel API",
    "body": "Updated post content."
}
```

**Login**

POST `/api/login`

```json
{
    "email": "user@example.com",
    "password": "your-password"
}
```

The login response returns an API token.

### Sanctum Authentication

Implemented Laravel Sanctum for API token authentication.

Protected endpoints require a Bearer token in the request header:

```http
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

The logout endpoint revokes the current access token.

### HTTP Status Codes

| Status Code | Meaning                       |
| ----------- | ----------------------------- |
| 200         | Request successful            |
| 201         | Resource created successfully |
| 401         | Unauthenticated               |
| 404         | Resource not found            |
| 422         | Validation error              |

### Frontend Integration

Created `api-demo.blade.php` to consume the REST API using JavaScript `fetch()`.

Frontend functionality:

- API login and logout
- Retrieve and display posts
- Create new posts
- Edit existing posts
- Delete posts
- Store API token in browser localStorage

### CORS Configuration

Configured Cross-Origin Resource Sharing (CORS) for API requests.

### Testing

Verified the API through the frontend:

- GET requests retrieve posts.
- POST requests create posts.
- PUT requests update posts.
- DELETE requests remove posts.
- Sanctum authentication protects write operations.

### Technologies Used

- Laravel
- PHP
- Laravel Sanctum
- Laravel API Resources
- RESTful APIs
- JavaScript Fetch API
- JSON
- CORS

---

## Week 4 - Day 3: Deployment

### Overview

Prepared the Laravel application for production deployment and documented the deployment procedure for shared hosting environments such as Hostinger.

**Deployment status:** Production configuration and Laravel optimization completed locally. Live hosting deployment is pending because hosting access has not been provided.

### Production Environment Configuration

Prepared a production environment template in `.env.example`.

Production settings include:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

Configured production database and mail environment variables using placeholders.

Actual production credentials must be supplied through the hosting environment and must not be committed to GitHub.

### Laravel Optimization

Successfully executed the following Artisan commands:

```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

These commands prepare Laravel configuration, routes and views for production.

To clear cached files during development:

```bash
php artisan optimize:clear
```

### Hostinger Deployment Procedure

The following steps describe the planned deployment process for Hostinger shared hosting.

**1. Prepare the hosting environment**

- Create a hosting account and connect a domain.
- Select a PHP version compatible with the Laravel application.
- Create a MySQL database and database user.
- Enable the required PHP extensions.

**2. Upload Laravel application files**

Upload the Laravel application using FTP or SSH.

Recommended folder structure:

```text
/home/username/
    laravel_project/
        app/
        bootstrap/
        config/
        database/
        resources/
        routes/
        storage/
        vendor/
        artisan
        .env

    public_html/
        index.php
        .htaccess
        build/
        css/
        js/
```

Keep application files outside the publicly accessible directory wherever possible. Configure the web server document root to point to Laravel's `public` directory.

**3. Configure production environment**

Create the production `.env` file on the server and configure:

- APP_ENV=production
- APP_DEBUG=false
- APP_URL with the actual domain
- MySQL database credentials
- Mail server credentials
- A securely generated application key

Never expose the `.env` file or commit actual credentials to GitHub.

**4. Install dependencies and prepare the database**

Run the following commands through SSH:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
```

Only generate an application key for a new deployment. Preserve the existing key when updating an application that already has encrypted data or sessions.

**5. Optimize the application**

```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**6. Configure file permissions**

Recommended baseline permissions:

| Item                      | Permission             |
| ------------------------- | ---------------------- |
| Directories               | 755                    |
| Files                     | 644                    |
| storage directory         | Writable by web server |
| bootstrap/cache directory | Writable by web server |

The web server must have write access to Laravel's `storage` and `bootstrap/cache` directories. Use the minimum permissions required by the hosting environment.

**7. Verify the live application**

After deployment, verify:

- Home and About pages load.
- Registration and login work.
- Logout works.
- Email verification works with configured mail settings.
- Student CRUD operations work.
- Blog CRUD operations work.
- API GET, POST, PUT and DELETE endpoints work.
- Sanctum token authentication works.
- Database connections work.
- Static assets load correctly.
- No debug information or sensitive credentials are exposed.

### Deployment Checklist

- [x] Prepared production environment template.
- [x] Configured production environment values in `.env.example`.
- [x] Ran Laravel optimization commands.
- [x] Verified local application tests.
- [x] Documented Hostinger deployment procedure.
- [ ] Obtained hosting account and domain.
- [ ] Uploaded application files to hosting.
- [ ] Configured production database and credentials.
- [ ] Set production file permissions.
- [ ] Tested application using live URL.

### Deployment Status

The application has been prepared and tested locally. Actual deployment and live URL verification remain pending because hosting credentials have not been provided.

### Technologies Used

- Laravel
- PHP
- MySQL
- Composer
- Artisan CLI
- Hostinger Shared Hosting
- FTP / SSH
- Git and GitHub
