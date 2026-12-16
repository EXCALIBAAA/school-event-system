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

The interface uses the **EventFlow** visual identity in a *Graphite & Vermilion* palette:

| Role | Colour |
|---|---|
| Sidebar / dark surfaces | Ink `#202124` |
| Hover / secondary dark | Graphite `#3F444B` |
| Primary actions, active nav, financial highlights | Vermilion `#EA4335` |
| Borders | Light Gray `#E8EAED` |
| Cards | White `#FFFFFF` |
| Page background | `#F5F5F5` |
| Secondary text | `#71717A` |
| Income / success | `#16A34A` |
| Pending / warning | `#F59E0B` |

Vermilion is deliberately reserved for primary actions, the active navigation item and the headline
money figure on each dashboard — everything else stays graphite or ink. Cards use crisp borders
instead of shadows for a minimalist, high-contrast look.

Typography is **Inter** for the interface and **Poppins** for headings and dashboard titles.

All three role dashboards share one layout with stat cards, upcoming events, a funds chart drawn as
inline SVG, a progress ring, and a recent activity feed. Event thumbnails and the header crowd
artwork are local SVGs in `public/img/`, so the prototype works without remote images or chart
libraries.

## Roles

| Role | Navigation |
|---|---|
| Student | Dashboard, Events, Payments, Payment History, Profile |
| Faculty | Dashboard, Events, Contributions, Payments, Expenses, Liquidation Reports, Profile |
| Administrator | Dashboard, User Management, Events, Event Approvals, Payments, Financial Reports, Liquidation Reviews, Announcements, Profile |

## Project structure

```text
app/Support/Demo.php          shared data access, totals, percentages, chart geometry
config/demo.php               sample data (one people list feeds users + profiles)
resources/views/
├── layouts/app.blade.php
├── components/
│   ├── sidebar.blade.php
│   ├── navbar.blade.php
│   ├── notification.blade.php
│   ├── modal.blade.php
│   ├── stat-card.blade.php      shared stat card
│   ├── dash-stat.blade.php      dashboard stat card
│   ├── dash-events.blade.php    upcoming events card
│   ├── funds-chart.blade.php    SVG funds chart card
│   ├── event-progress.blade.php progress ring card
│   ├── activity-feed.blade.php  recent activity card
│   ├── profile-card.blade.php   profile summary card
│   └── profile-form.blade.php   profile form card
├── auth/login.blade.php
├── student/    (6 pages)
├── faculty/    (9 pages — event feed lives in faculty/events.blade.php)
└── admin/      (9 pages)
```

Every page extends `layouts.app` and sends its navigation through named routes defined in
`routes/web.php`.

## Where the logic lives

- **`app/Support/Demo.php`** is the single place for lookups, totals, percentages and the
  funds-chart geometry. Blade files only describe the UI, so the same number is never
  calculated twice. Replace this class with real models later.
- **`config/demo.php`** holds the sample data. People live in one `$people` list; `users`
  and `profiles` are derived from it. `referenceDate` is the prototype's fixed "today", so
  "Upcoming Events" stays stable.
- **`public/js/app.js`** owns every page interaction. Actions are registered in `ACTIONS`
  and `FORM_ACTIONS` and use event delegation, so there are no inline handlers.

## Tests

```bash
php artisan test
```

`EventFlowRoutesTest` renders all 25 pages, checks the 404 for unknown events and old
`/organizer/*` URLs. `DemoDataTest` guards the shared helpers.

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
