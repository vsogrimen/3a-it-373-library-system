# Library System – Functional Enhancements

This project extends the original **3a-it-373-library-system** Laravel repository.

## Added functionalities

1. **Dashboard** – dynamically counts total, available, checked-out, and overdue books; displays recent loans.
2. **Borrow and Return** – records the borrower and due date, prevents duplicate active loans, and restores availability on return.
3. **Borrowing History** – records the book title, author, borrower, issuing and receiving staff, and dates; supports active/returned/overdue filters and search.
4. **Advanced Book Filtering** – combines title/author search, category, and availability filters.
5. **Overdue Tracking** – marks an outstanding loan overdue after its due date (the due date itself is still valid); displayed in the dashboard, book catalog, and loan history.

Original login, registration, role permissions, book creation/editing/deletion, covers, categories, and pagination are retained. Only admins may delete books. Active loans must be returned before deletion, and completed loan history is preserved even if a book is deleted.

Each catalog record represents one lendable book copy. The new migration adds a separate loans table; it does not remove existing records. App time zone is configurable with APP_TIMEZONE; new local setups default to Asia/Manila in the example configuration.

## Run locally (Windows PowerShell / VS Code terminal)

Use PHP 8.5 and Composer 2 (the versions used to verify this update), with the SQLite extension enabled. Open the extracted project folder containing artisan and composer.json. The existing Pico CSS is served directly, so the library pages do not need an npm build.

For a **fresh copy**:
```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000/books. For a new database seeded with the original project's demo accounts:

| Role | Email | Demo password |
| --- | --- | --- |
| Administrator | admin@example.com | password |
| Staff | staff@example.com | password |

These are original local demo accounts only; do not use them in a public deployment. Registration is also available. The seeded books and categories are supplied by the original project.

If upgrading an **existing** configured project, back up the database first, preserve the existing .env and application key, run composer install and php artisan migrate, and optionally set APP_TIMEZONE=Asia/Manila in .env. Do not reseed or run migrate:fresh on a database containing real data. Rolling back the new loans migration would delete loan history.

## Demonstration

- Log in, open Dashboard, and observe the counts.
- Open Books, select a category and Available status, and choose a book.
- Enter a fictional borrower name and select a due date. Confirm borrowing.
- Check that the book becomes Borrowed, dashboard counts update, and its record appears in Borrowing History.
- Return the book from its details or history page. The book becomes Available again, and the completed loan remains in history.
- The Overdue filter selects past-due loans that have not been returned. A loan due today is not overdue.

## Testing and submission

Run `php artisan test` after setup. The feature tests check permissions, filters, borrowing/returning, duplicate borrowing and return prevention, overdue calculation, validation, history retention, and HTML escaping.

Submit the source code, not the generated vendor directory or live database. Do not upload .env, database/database.sqlite, temporary logs, or real borrower records. If submitting on GitHub, fork the professor's original repository, copy the modified source files into a feature branch of the fork, commit, push, and open a pull request to the professor's main branch if requested. Do not push to the original repository unless granted permission.

The original dependency lockfile is preserved. Review the existing Composer audit findings, account provisioning, and production configuration before public deployment. This is a local classroom project, not a production security review.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
