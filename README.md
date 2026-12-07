# AQUITIANE — Integrated Retail Sales and Inventory Management System

A Laravel 11 (PHP 8.2+) port of the AQUITIANE system for a single convenience
store, built for Divine Word College of Calapan — ITP108L System Integration
and Architecture, December 2026.

This is a PHP/MySQL port of the system first built in Muse. It follows the
same docx scope and the same design as the M.C Car Inventory and Point of
Sale System reference (Laravel 9) that the project is modeled on.

## Scope (per the AQUITIANE.docx)

- **2 roles only:** Administrator and Cashier
- **Cash-only POS** — no GCash, Maya, card, or QR payments
- **One convenience store**, inventory counted by unit
- **No** suppliers / purchase orders, **no** members / loyalty, **no**
  expiry tracking by batch, **no** shifts, **no** discount, **no**
  void / return
- **No deletion anywhere** — products and staff are archived / deactivated
  instead of deleted, and the Audit Log is append-only

## Features

- **Auth** — server-side login with bcrypt-hashed passwords, "Keep me signed
  in" (remember me), failed-login attempts recorded in the Audit Log.
- **Dashboard** — today's sales / transactions / profit, inventory value,
  sales line chart with date filter (Today / Last 7 Days / Last 30 Days /
  This Month / Custom), category trend pie chart (5 visible legend items,
  rest scrollable), Top 8 best sellers, low-stock alerts, recent sales.
- **POS** — product grid with search and category chips, sticky Current Sale
  panel with quantity +/− and line removal, cash tendered with Exact / ₱20 /
  ₱50 / ₱100 / ₱500 / ₱1000 shortcuts, automatic change, "Short by ₱XX.XX"
  guard (Complete Sale stays disabled until tendered covers the total),
  stock deducted on sale, receipt numbers `AQ-00001`, `AQ-00002`, …
- **Sales History** — every sale with receipt, date/time, cashier, items,
  cash tendered and change; search; 10 rows per page with pagination.
- **Inventory** — Active Products / Archived tabs with counts; search by name
  or SKU, category and stock-status filters; icon-only actions (Adjust Stock,
  Edit, Archive) with confirmation dialogs; 2-step Add Product wizard
  (Basics → Inventory, SKU auto-generated); Manage Categories dialog
  (add / rename, no delete). **Cashiers see Inventory view-only** — no
  Archived tab and no add / edit / archive / adjust controls, enforced
  server-side as well.
- **Stock History** — full-screen view (sidebar stays visible) from the
  "Stock History" button beside "+ Category": all stock movements (date,
  product, type, qty change, stock before → after, reason) with search,
  type filter, 10-per-page pagination and a "Back to Inventory" button.
- **Reports** — report-type tabs (Sales Report, Product Sales / Best Sellers,
  Out of Stock, Low Stock, Income / Revenue Trend, Inventory Report), Print
  and Export to Excel buttons, filter card (search + date-range dropdown),
  "Showing: …" info line, 10 rows per page with pagination. **No summary
  stat cards in Reports.** The totals footer
  ("Total · N transactions · M items · ₱…") appears **only in the print
  layout**, never on screen.
- **Staff Management (Admin only)** — create cashier accounts with validation
  (full name, username with no spaces, unique username, password min.
  8 characters + confirm password); Active / Deactivated tabs with counts;
  Deactivate / Reactivate with confirmation dialogs. The Administrator
  account is never listed here.
- **Audit Log (Admin only, sidebar under System)** — append-only log of
  Cashier and Administrator activity: logins / logouts / failed logins, POS
  sales, stock adjustments, product create / edit / archive and price
  changes, category create / rename, staff create / deactivate, report
  exports and prints. Columns: Name → Role → Action → Date & Time →
  Details. Search and filter by user / role / action / date, 10 rows per
  page. Entries can never be edited or deleted.

## Tech stack

- PHP 8.2+ (developed on PHP 8.3), Laravel 11, MySQL 8 (MariaDB also works)
- Blade views, plain CSS (no build step — no `npm run build` needed)
- Chart.js via CDN for the Dashboard charts (needs internet; the rest of the
  app works offline)

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Configure the environment
cp .env.example .env
php artisan key:generate

# 3. Edit .env for your MySQL server
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=aquitiane
#    DB_USERNAME=root
#    DB_PASSWORD=your-password

# 4. Create the database, then migrate and seed
php artisan migrate --seed

# 5. Serve
php artisan serve
# Open http://127.0.0.1:8000
```

> **Local test without MySQL:** set `DB_CONNECTION=sqlite` in `.env` and
> run `touch database/database.sqlite` before `php artisan migrate --seed`.

## Default logins (demo accounts — change before any real use)

| Role          | Username  | Password    |
| ------------- | --------- | ----------- |
| Administrator | `admin`   | `admin123`  |
| Cashier       | `cashier` | `cashier123` |

These are demo passwords, deliberately simple so the system can be tested
quickly. **Change them before the defense demo or any real use** — an admin
can create new cashier accounts under Staff Management, and a new admin
password can be set with
`php artisan tinker --execute="App\Models\User::where('username','admin')->first()->update(['password' => Hash::make('new-password')]);"`.

## Seeded data

- **9 categories:** Drinks, Snacks, Bread & Bakery, Noodles, Fresh & Produce,
  Ready-to-Eat, Canned Goods, Personal Care, Household
- **28 products** (24 active, 4 archived) with real SKUs, barcodes, cost and
  selling prices, stock and reorder points
- **21 sales, Dec 1–5, 2026** (receipts `AQ-00001`–`AQ-00021`, total
  **₱2,789.00**, gross profit **₱924.00**) with line items, cash tendered and
  change, plus the matching stock movements and audit-log entries
- One seeded product, **Banana Cue (per stick)**, was sold in two of the
  sample receipts but is no longer in the catalog; its sale lines and stock
  movements are kept with the product name recorded (costed at ₱8.00 so the
  seeded gross profit matches the original system).

Money is stored as **integer centavos** in the database (₱75.00 = `7500`).

## Project layout

```
app/Http/Controllers/   Auth, Dashboard, POS, Sales, Inventory, Reports,
                        Staff, AuditLog controllers
app/Http/Middleware/    EnsureAdmin (admin-only routes)
app/Models/             User, Category, Product, Sale, SaleItem,
                        StockMovement, AuditLog
database/migrations/    users, categories, products, sales, sale_items,
                        stock_movements, audit_logs
database/seeders/       users, categories, products (28), sales (21)
resources/views/        layouts, auth, dashboard, pos, sales, inventory,
                        reports, staff, audit-log
public/css/app.css      full design system (teal sidebar #063a3c, light
                        content, 8px radius, 12px login card)
```

## Notes / known limitations

- The app was verified end-to-end locally (PHP 8.3 + SQLite): migrations and
  seeders, both logins, all pages as admin and as cashier (including the
  403s for cashier on Staff Management, Audit Log and inventory mutations),
  a real POS checkout, product create with auto-SKU and pesos→centavos
  conversion, staff create / deactivate / reactivate, report export and
  print. It has **not** been run against MySQL yet — run the setup above
  against your MySQL server and re-run `php artisan migrate --seed` there.
- Dashboard charts load Chart.js from a CDN; without internet the charts
  stay empty (tables and lists still render).
- Receipt printing uses the browser print dialog.
