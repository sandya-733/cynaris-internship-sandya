# Laravel API Integration – Deployment

## Overview
A Laravel 13 Task Management application with RESTful APIs, Laravel Sanctum authentication, and a JavaScript Fetch API frontend. This project is prepared for deployment using Render free hosting.

## Production Configuration

Update the production environment variables in Render:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-render-url.onrender.com
```

Configure the database credentials and other required environment variables in the Render dashboard. Do not upload the `.env` file or secret credentials to GitHub.

## Deployment Platform

**Platform:** Render (Free Tier)

**Deployment Method:** GitHub integration with Docker.

### Deployment Steps

1. Create a free account on Render.
2. Connect your GitHub account.
3. Select the `cynaris-internship-sandya` repository.
4. Configure the deployment to use the `api_integration` project.
5. Configure the Docker environment and required environment variables.
6. Configure the production database connection.
7. Deploy the application.
8. Open the generated public URL and test the application.

## Laravel Optimization Commands

Run these commands in the production environment:

```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## File Permissions

Use the following permissions where applicable:

- Directories: `755`
- Files: `644`
- Laravel `storage` and `bootstrap/cache` directories must be writable by the application.

## Deployment Checklist

- [ ] Configure production environment variables.
- [ ] Set `APP_DEBUG=false`.
- [ ] Configure production database.
- [ ] Upload or deploy project files.
- [ ] Set correct file permissions.
- [ ] Run Laravel optimization commands.
- [ ] Test application routes.
- [ ] Test API authentication and CRUD operations.
- [ ] Verify the live application.

## Live Application

**Deployment Platform:** Render

## Technologies

- Laravel 13
- PHP 8.3+
- Laravel Sanctum
- MySQL / PostgreSQL (depending on production database configuration)
- JavaScript Fetch API
- HTML and CSS
- Render Cloud Hosting
- GitHub

## Deployment Notes

Render deployment uses GitHub and Docker rather than Hostinger FTP. The application must be configured for the Render environment before deployment.