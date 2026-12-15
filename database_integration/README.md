# Database Integration – Week 3 Day 4

## Project Description
This project demonstrates database integration using Laravel and Eloquent ORM. It includes migrations, model relationships, factories, database seeding, and Eloquent queries.

## Technologies Used
- PHP
- Laravel 13
- SQLite / MySQL
- Eloquent ORM

## Features

### 1. Database Migrations
Created two database tables:
- **posts** – stores post titles and content.
- **comments** – stores comments linked to posts using a foreign key.

### 2. Eloquent Models and Relationships
- `Post` model uses `hasMany()` to connect with comments.
- `Comment` model uses `belongsTo()` to connect with a post.

### 3. Factories and Database Seeding
Created factories to generate fake posts and comments.

The seeder generates:
- 20 posts
- 60 comments (3 comments per post)

Command:

```bash
php artisan db:seed
```

### 4. Eloquent Queries

The `PostController` demonstrates:

```php
$posts = Post::where('id', '>', 0)
    ->orderBy('created_at', 'desc')
    ->with('comments')
    ->get();
```

- `where()` – filters posts.
- `orderBy()` – sorts posts by creation date.
- `with()` – loads related comments using eager loading.

### 5. Testing

Route:

`http://127.0.0.1:8000/posts`

The route returns posts along with their related comments in JSON format.

## How to Run

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Open `http://127.0.0.1:8000/posts` to view the results.

## Learning Outcome
Learned to integrate databases with Laravel, create migrations, establish Eloquent relationships, generate fake data using factories, and retrieve related records using Eloquent queries.