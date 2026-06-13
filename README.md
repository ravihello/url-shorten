# URL Shortener System

A Laravel-based URL Shortener application with Role-Based Access Control (RBAC).

## Features

* Super Admin

  * Manage Companies
  * View Company-wise User Count
  * View All Short URLs

* Admin

  * Create Users
  * Generate Short URLs
  * View Company URLs

* Member

  * Generate Short URLs
  * View Own URLs
  * Track URL Hits

## Tech Stack

* PHP 8.x
* Laravel 12
* MySQL
* Bootstrap
* Spatie Laravel Permission

## Installation

### Clone Repository

```bash
git clone <repository-url>
cd url-shorten
```

### Install Dependencies

```bash
composer install
npm install
```

### Create Environment File

```bash
cp .env.example .env
```

Update database credentials in `.env`.

### Generate Application Key

```bash
php artisan key:generate
```

### Run Migrations

```bash
php artisan migrate
```

### Seed Roles and Permissions (if applicable)

```bash
php artisan db:seed
```

### Start Application

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```
    For SuperAdmin login credentials are -- 
    username = superadmin@example.com
    password - password123
## AI Usage Disclosure

The following AI tools were used during development:

* ChatGPT

  * Assisted in understanding Laravel relationships
  * Helped with debugging route and authentication issues
  * Helped improve dashboard UI structure
  * Assisted with URL Shortener implementation ideas

All project architecture, implementation decisions, and final code integration were completed manually.
