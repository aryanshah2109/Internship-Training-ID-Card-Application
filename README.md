# Student ID Card Portal

A Laravel application for students to apply for a college ID card, request changes to an issued card, and track request status. Administrators can review applications, approve or reject requests, and browse active cards.

## Features

- Student and administrator sign-in
- Student dashboard with current ID card and application history
- New card applications with supporting documents
- Change requests for existing card details
- Admin review queue with approval and rejection actions
- Active ID card directory and request document downloads
- Seeded demo accounts and sample records

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

The project uses Laravel 13, Vite, and Tailwind CSS 4. The default local database is SQLite.

## Setup

```bash
composer run setup
```

The setup script installs PHP and JavaScript dependencies, creates the local environment file and application key, runs migrations, and builds frontend assets. To run setup steps individually:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

On macOS or Linux, use `cp .env.example .env` in place of the Windows `copy` command. The app is configured for SQLite by default; ensure the SQLite database file exists before migrating if your setup does not create it automatically.

## Run locally

```bash
composer run dev
```

This starts the Laravel development server and frontend tooling. The application is available at `http://localhost:8000` with the default environment settings.

To run only the Laravel server after building frontend assets:

```bash
php artisan serve
```

## Demo accounts

Seed the database with `php artisan db:seed` to load the demo accounts. The seeder defines the demo usernames and shared password.

| Role | Username |
| --- | --- |
| Administrator | `admin` |
| Student | `230000116001` |
| Student | `230000116002` |
| Student | `230000116003` |
| Student | `230000116004` |
| Student | `230000116005` |
| Student | `230000116006` |
| Student | `230000116007` |

These credentials and sample data are intended for local demonstration only. Replace them and review application security settings before deploying an instance for real users.

## Useful commands

```bash
php artisan migrate --seed   # Apply migrations and load demo records
php artisan db:seed          # Reload demo records
php artisan test             # Run the test suite
npm run dev                  # Run the Vite development server
npm run build                # Build frontend assets for production
```

## Project structure

- `app/Http/Controllers` — student and admin portal actions
- `app/Models` — users, students, ID cards, requests, documents, and branches
- `database/migrations` — application database schema
- `database/seeders/DatabaseSeeder.php` — repeatable demo data
- `resources/views` — Blade pages for authentication and both portals
- `routes/web.php` — web routes
