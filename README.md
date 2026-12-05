# FixItNow - Project Development 1 (Account Feature)

Source code for the Account increment: registration, login/logout with lockout,
role-based dashboards (Customer, Service Provider, Administrator), profile and
password change, and administrator user management with provider verification.

Stack: Laravel 11 (PHP 8.3), MySQL 8, Blade + Bootstrap 5 (CDN).

## Setup

1. Install PHP 8.3+, Composer and MySQL 8. Create an empty database named `fixitnow`.
2. Create a fresh Laravel project:
       composer create-project laravel/laravel FixItNow
       cd FixItNow
3. Copy everything from this folder into the project, replacing files when asked
   (`app/`, `bootstrap/app.php`, `database/`, `resources/views/`, `routes/web.php`, `tests/`).
4. Open `.env` and apply the lines from `env-additions.txt`.
5. Run:
       php artisan key:generate
       php artisan migrate:fresh --seed
       php artisan serve
6. Open http://127.0.0.1:8000

## Test accounts (created by the seeders)

| Role             | Email                  | Password           |
|------------------|------------------------|--------------------|
| Admin            | admin@fixitnow.test    | FixAdmin#2026      |
| Customer         | customer1@example.com  | Customer#2026Demo  |
| Service Provider | provider1@example.com  | Provider#2026Demo  |

## Run the automated tests

    php artisan test

## Where each requirement lives

| Requirement in the report                         | Implemented in |
|---------------------------------------------------|----------------|
| Registration, validation, duplicate email         | RegisterRequest, RegisterController, AccountService::register, unique index in users migration |
| bcrypt hashing, no plain-text passwords           | `hashed` cast in User model, BCRYPT_ROUNDS=12 |
| Generic login error, 5-fail / 10-minute lockout   | AccountService::authenticate (failed_attempts, lockout_until) |
| Disabled users cannot log in / lose access at once| AccountService::authenticate, EnsureRole middleware |
| Logout (CSRF POST, session destroyed, no cache)   | LoginController::destroy, EnsureRole cache headers |
| Role dashboards, role menus, Access Denied (403)  | routes/web.php, EnsureRole, layouts/app.blade.php, errors/403.blade.php |
| Guests redirected to Login                        | bootstrap/app.php (redirectGuestsTo) |
| Profile view/edit, password change                | ProfileController, ProfileRequest, ChangePasswordRequest |
| Admin: search users, change role, enable/disable  | Admin/UserController, admin/users.blade.php |
| Provider verification (Pending/Verified/Rejected) | Admin/UserController::verifyProvider, admin/dashboard.blade.php |
| Models and tables                                 | User, ProviderProfile, ServiceCategory, Service + migrations |
| Admin and test accounts                           | AdminSeeder, DemoSeeder |
- Registration: Customer or Provider, bcrypt passwords, unique lower-case email.
- Login: generic error, 5 failed attempts lock the account for 10 minutes.
- Roles: Customer, Provider and Admin dashboards enforced by role middleware.
- Profile: edit name, phone and email alerts. Providers also edit business name and service area.
- Password change: requires the current password and a strong new password.
