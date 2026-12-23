# BE21 – Laravel Authentication and Authorization

A fresh Laravel 12 Employee Management System assignment project. Includes session authentication, registration, login/logout, password reset, remember-me, Admin/Employee roles, an active-account middleware, and an Employee Policy.

## Requirements
- PHP 8.2+
- Composer
- MySQL/MariaDB (XAMPP is fine)
- PHP extensions required by Laravel, including `pdo_mysql` for MySQL

## Install on Windows / XAMPP
1. Extract this folder to `C:\xampp\htdocs\BE21`.
2. Open PowerShell in that folder.
3. Run:
   ```powershell
   composer install
   Copy-Item .env.example .env
   ```
   If `.env` already exists, do not overwrite it.
4. Create a MySQL database named `be21_employee_portal` in phpMyAdmin.
5. Check `.env`: `DB_DATABASE=be21_employee_portal`, `DB_USERNAME=root`, and your MySQL password.
6. Run:
   ```powershell
   C:\xampp\php\php.exe artisan key:generate
   C:\xampp\php\php.exe artisan migrate --seed
   C:\xampp\php\php.exe artisan serve
   ```
7. Open `http://127.0.0.1:8000`.

## Demo accounts
| Role | Email | Password | Status |
|---|---|---|---|
| Admin | admin@example.com | Admin@12345 | Active |
| Employee | ayesha@example.com | Employee@12345 | Active |
| Employee | ali@example.com | Employee@12345 | Inactive |

Change these demo passwords before using the project beyond local assignment testing.

## Password reset in local development
The default `.env` uses `MAIL_MAILER=log`. Laravel writes reset email content to `storage/logs/laravel.log`. Open the latest log entry, copy the reset URL, and paste it into the browser. Configure SMTP in `.env` for real email delivery.

## Authorization rules
- Registration creates only Employee-role accounts.
- Admin-only employee list and status management are enforced by a Gate/Policy.
- Employee profile viewing is restricted to the employee linked to the authenticated user.
- Inactive users are logged out by the `active` middleware.
- Do not rely on a role value submitted by a browser; the role is stored server-side.

## Notes
- The ZIP intentionally excludes `vendor/`; run `composer install`.
- The included employee schema is based on the BE20 exercise. It expects the earlier departments, designations, and employees migrations to run before the BE21 user-link migration.
- Password reset uses Laravel's standard password broker and token table.
