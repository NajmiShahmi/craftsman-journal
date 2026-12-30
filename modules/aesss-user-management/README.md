# AESSS User Management

Standalone Laravel 13 application for the AESSS User Management module.
It is kept separate from the Journal application at the repository root to
avoid overwriting its authentication, database tables and routes.

## Run locally

Requires PHP 8.3+, Composer and the SQLite PHP extension. From this directory:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
php artisan serve
```

Open http://localhost:8000. Register a Parent account to create its first
child profile. Staff registration requires a locally configured
`AESSS_STAFF_CODE`. Alternatively, register a Parent and use
`php artisan aesss:bootstrap-first-staff` in the local environment to grant
the first Staff profile. Subsequent access can be managed by Staff.

## Password reset email

The example uses the log mail transport. For Gmail SMTP, configure the
`MAIL_*` values in your local `.env` as described in
[password-reset-email.md](docs/password-reset-email.md). Keep credentials
out of Git. Set `APP_URL` to the reachable application URL.

## Tests

```powershell
php vendor/phpunit/phpunit/phpunit
```

Tests use an in-memory SQLite database and fake mail. This standalone version
covers account, profile and role management. Screening, games, reporting and
the notification UI are outside this module.
