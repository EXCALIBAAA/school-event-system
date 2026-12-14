# School Event Planning and Financial Management System

A Laravel + Blade frontend prototype for planning school events and managing their finances.
The project follows a fixed per-role Blade structure so it can grow into a full database-backed
system later.

## Technology

- Laravel (PHP) with Blade templates
- Bootstrap 5 + Bootstrap Icons
- Custom CSS in `public/css/style.css`
- Vanilla JavaScript in `public/js/app.js`
- Static sample data in `config/demo.php` (no database yet)

## Design

The interface uses the **EventFlow** visual identity: a navy sidebar (`#0F1B33`), cream canvas
(`#F7F1E8`), and gold accents (`#F2B233`). All three role dashboards share one layout with
stat cards, upcoming events, a funds chart drawn as inline SVG, a progress ring, and a recent
activity feed. Event thumbnails and the header crowd artwork are local SVGs in `public/img/`,
so the prototype works without remote images or chart libraries.

## Roles

| Role | Navigation |
|---|---|
| Student | Dashboard, Events, Payments, Payment History, Profile |
| Faculty | Dashboard, Events, Contributions, Payments, Expenses, Liquidation Reports, Profile |
| Administrator | Dashboard, User Management, Events, Event Approvals, Payments, Financial Reports, Liquidation Reviews, Announcements, Profile |

## Project structure

```text
resources/views/
├── layouts/app.blade.php
├── components/
│   ├── sidebar.blade.php
│   ├── navbar.blade.php
│   ├── notification.blade.php
│   └── modal.blade.php
├── auth/login.blade.php
├── student/    (6 pages)
├── faculty/    (9 pages — event feed lives in faculty/events.blade.php)
└── admin/      (9 pages)
```

Every page extends `layouts.app` and sends its navigation through named routes defined in
`routes/web.php`.

## Running the app

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Then open the URL printed by `php artisan serve` (usually http://127.0.0.1:8000).

With XAMPP/Apache, browse to `http://localhost/laravel/public`.

## Prototype limitations

- No database connection, migrations, or models yet.
- No real authentication — `/login` lets you pick a demo role.
- Data in `config/demo.php` is the starting point for every page.
- Buttons and forms update the page they are on: payments can be submitted and verified,
  users created or toggled, proposals approved, expenses recorded, liquidation reports
  submitted and reviewed, announcements posted, and events edited in place (rows, badges
  and totals update immediately).
- Nothing is sent to a server, so all changes reset on page reload.
