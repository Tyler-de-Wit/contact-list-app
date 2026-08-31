# Contact List 2026 S1

Laravel 13 application for the FED contact list project. The codebase includes authentication, admin topic management, user management scaffolding, client profile/dashboard pages, and database-backed session, cache, and queue configuration.

## Assessment Requirement

The assessment requires extending the supplied Laravel Contact List scaffold into a database-driven feature using MariaDB. Authenticated users must be able to create, view, edit, and delete only their own contacts, with server-side validation and ownership controls.

It also requires appropriate Laravel MVC structure: migrations, Contact and User relationships, routes, controllers, Blade views, seed/test data, and Pest tests covering CRUD, validation, authentication, and unauthorised access. Keep meaningful staged Git commits, document setup and testing in the README, and be ready to explain the implementation in an individual validation interview.

## Requirements

- PHP 8.4 or newer
- Composer
- Node.js 20 or newer
- npm or pnpm
- SQLite

## Quick Start

1. Install PHP dependencies:

    ```bash
    composer install
    ```

2. Install frontend dependencies:

    ```bash
    npm install
    ```

3. Create the environment file if needed:

    ```bash
    cp .env.example .env
    ```

4. Generate the application key:

    ```bash
    php artisan key:generate
    ```

5. Create the SQLite database file:

    ```bash
    touch database/database.sqlite
    ```

6. Run the migrations and seed the database:

    ```bash
    php artisan migrate --seed
    ```

7. Start the frontend dev server:

    ```bash
    npm run dev
    ```

8. In a second terminal, start Laravel:

    ```bash
    php artisan serve
    ```

9. Optional: in a third terminal, run the queue worker because the app is configured to use the `database` queue driver:

    ```bash
    php artisan queue:listen --tries=1
    ```

The app is then available at `http://127.0.0.1:8000`.

## One-Command Setup

Composer includes a `setup` script:

```bash
composer run setup
```

This installs Composer packages, copies `.env.example` when `.env` is missing, generates the app key, runs migrations, installs Node packages, and builds frontend assets.

## Development Commands

- `composer dev` runs `php artisan serve`, `php artisan queue:listen --tries=1`, and the Vite dev server together.
- `composer dev-linux` also starts Laravel Pail and Mailpit.
- `composer dev-win` and `composer dev-win-npm` are Windows-oriented variants.
- `npm run dev` starts Vite only.
- `npm run build` builds production frontend assets.
- `composer test` clears config, runs Pint in check mode, then runs the test suite.
- `composer phpstan` runs static analysis.

## Environment Notes

The default `.env.example` is already configured for local SQLite development:

- `DB_CONNECTION=sqlite`
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`
- `MAIL_MAILER=log`

Because sessions, cache, and queues use database drivers, you must run migrations before logging in locally.

If you want email testing instead of log mail, set Mailpit or another SMTP server and update `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, and `MAIL_PASSWORD`.

## Seeded Accounts

Running `php artisan migrate --seed` creates these users:

- `supervisor@example.com` / `Password1`
- `admin@example.com` / `Password1`
- `staff@example.com` / `Password1`
- `client@example.com` / `Password1`
- `client2@example.com` / `Password1`
- `client3@example.com` / `Password1`
- `client4@example.com` / `Password1`

Some client accounts are intentionally unverified, and `client4@example.com` is seeded as suspended.

## Current Route Configuration

At the moment, [routes/web.php](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes/web.php:1) only loads:

- [routes/web.admin.php](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes/web.admin.php:1)
- [routes/auth.php](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes/auth.php:1)

The static site routes in [routes/web.static.php](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes/web.static.php:1) and client routes in [routes/web.client.php](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes/web.client.php:1) exist, but are currently commented out in `routes/web.php`. If you expect the public pages or client dashboard routes to be live, uncomment those `require` statements.

## Useful Paths

- [README.md](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/README.md:1)
- [composer.json](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/composer.json:1)
- [package.json](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/package.json:1)
- [database/seeders](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/database/seeders)
- [routes](/Users/robbozinoz/Documents/nmtafe/SaaS/FED/contact-list-2026-s1/routes)
