# Laravel Blog CRUD Application

## Description
A simple Blog CRUD application built using Laravel. It allows users to create, view, update, and delete blog posts with database storage and form validation.

## Technologies Used
- PHP 8.3
- Laravel 13
- SQLite
- Blade
- HTML

## Features
- Create new blog posts.
- Display all saved posts.
- Edit existing posts.
- Delete posts.
- Validate form inputs using Laravel Form Requests.
- Display validation errors using Blade `@error`.
- Prevent duplicate post titles using unique validation.
- Display posts with pagination (5 posts per page).
- Protect forms using CSRF tokens.

## Installation and Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/sandya-733/cynaris-internship-sandya.git
   ```

2. Navigate to the project folder:
   ```bash
   cd cynaris-internship-sandya/blog_crud
   ```

3. Install dependencies:
   ```bash
   composer install
   ```

4. Create the environment file:
   ```bash
   copy .env.example .env
   ```

5. Generate the application key:
   ```bash
   php artisan key:generate
   ```

6. Run database migrations:
   ```bash
   php artisan migrate
   ```

7. Start the Laravel development server:
   ```bash
   php artisan serve
   ```

8. Open the application:
   http://127.0.0.1:8000/posts

## Screenshots

### Blog Posts Listing
![Posts List](screenshots/posts-list.png)

### Create Post
![Create Post](screenshots/create-post.png)

### Edit Post
![Edit Post](screenshots/edit-post.png)

### Validation Errors
![Validation Errors](screenshots/validation-errors.png)

## Learning Outcome
Learned to build a complete CRUD application in Laravel using Eloquent ORM, Form Request validation, Blade templates, database migrations, and pagination.