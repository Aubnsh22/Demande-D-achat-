# ProcureFlow

Internal purchase request management application built with Laravel. It covers request submission, approval, purchasing, receipt tracking and accounting closure.

## Workflow

```mermaid
flowchart LR
  A[Employee] --> B[Department manager]
  B --> C[Director]
  C --> D[Purchasing]
  D --> E[Receipt]
  E --> F[Accounting]
```

| Role | Responsibility |
|---|---|
| Employee | Submit and track requests |
| Responsable | Department approval |
| Directeur | Oversight and reporting |
| Service Achat | Orders, receipts and invoices |
| Comptable | Accounting closure |
| Admin | User administration |

## Stack

PHP, Laravel, Blade, Eloquent, relational database, Vite and PHPUnit.

## Local setup

Install PHP, Composer, Node.js and a supported database.

```bash
composer install
npm install
```

Copy `.env.example` to `.env` and configure your database, then run:

```bash
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

## Authorization

The application uses authentication and role middleware to restrict routes. See [role protection](SECURITE_ROLES.md) for the role mapping and implementation. Route-level checks should be complemented by authorization on individual records.

## Tests

Run `php artisan test` in a configured test environment. The suite has not been rerun as part of this documentation update.

Application logic is in `app/`, routes in `routes/`, views in `resources/views/`, and migrations in `database/`.
