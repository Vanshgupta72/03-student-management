# Student Management System

[![CI](https://github.com/Vanshgupta72/03-student-management/actions/workflows/php-ci.yml/badge.svg)](https://github.com/Vanshgupta72/03-student-management/actions/workflows/php-ci.yml)

A PHP 8 + MySQL application for managing student records. It includes login, a dashboard, and complete student create/read/update/delete/search workflows.

## Features

- Password-hash-based login (`password_hash` / `password_verify`).
- Session ID regeneration after successful login.
- Protected application pages.
- CSRF tokens on login, logout, create, update and delete actions.
- Prepared SQL statements for user-supplied values.
- Server-side field validation and HTML output escaping.
- Student add, list, edit, delete and search.
- Dashboard statistics.
- Responsive Bootstrap 5 interface.

## Application flow

```mermaid
flowchart TD
    A[Browser request] --> B[PHP session and authentication guard]
    B --> C[CSRF and server-side validation]
    C --> D[Prepared MySQL query]
    D --> E[Student records]
    E --> F[Escaped HTML response]
    F --> A
```

The application uses session-based login and MySQL-backed CRUD operations. Database-backed end-to-end tests require a configured MySQL or MariaDB instance; the CI workflow performs the checks documented in its pipeline.

## Requirements

- PHP 8.1+ (PHP 8.2+ recommended)
- MySQL 8+ or MariaDB
- PHP extensions: `mysqli`, `mbstring`
- Apache/Nginx with PHP support (XAMPP is suitable for local development)
- Internet access for Bootstrap CDN assets, or replace CDN assets with locally hosted copies.

## Local setup with XAMPP

1. Extract the project into `C:\xampp\htdocs\03_STUDENT_MANAGEMENT`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin and import `database/student_management.sql`.
4. Confirm `config/db.php` defaults match your local MySQL setup, or set `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` in the PHP process environment.
5. Create an admin login (see below).
6. Open `http://localhost/03_STUDENT_MANAGEMENT/`.

## Create the first admin account

From a terminal with PHP CLI available, generate a password hash. Replace the sample password with a strong password of your own:

```powershell
php -r "echo password_hash('ChangeThisPassword!', PASSWORD_DEFAULT), PHP_EOL;"
```

Copy the generated hash, then execute this SQL in phpMyAdmin:

```sql
INSERT INTO users (username, password_hash)
VALUES ('admin', 'PASTE_GENERATED_HASH_HERE');
```

Log in with username `admin` and the password used to generate the hash. Do not commit real credentials or `.env` files.

## Legacy source archive

The `legacy/` directory contains superseded copies kept for reference only. Apache deployments are explicitly denied access to this directory by `legacy/.htaccess`. If deploying with Nginx or another server, configure an equivalent deny rule for `/legacy/`; do not publish the archived PHP files as executable application routes.

## Run syntax checks

From the project root:

```bash
php -l index.php
php -l dashboard.php
```

To lint every active PHP file on Windows PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | Where-Object { $_.FullName -notmatch '[\\/]legacy[\\/]' } | ForEach-Object { php -l $_.FullName }
```

## Database configuration

`config/db.php` reads these environment variables:

- `DB_HOST` (default `localhost`)
- `DB_USER` (default `root`)
- `DB_PASS` (default empty; local XAMPP only)
- `DB_NAME` (default `student_management`)

Use a dedicated least-privilege database user and a strong password outside local development.

## Security notes and limitations

- This is a learning project, not a production-ready student information system.
- Use HTTPS in any shared environment and configure secure session cookies.
- Add login throttling / account lockout and audit logging before public deployment.
- Restrict admin account creation to trusted operators.
- Back up the database and define retention/deletion rules for personal student data.
- Do not store real student personal information in a public demo.
- Bootstrap and Bootstrap Icons are loaded from public CDNs; pin and self-host assets if your deployment requires supply-chain control.
