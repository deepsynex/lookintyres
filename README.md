# Klever Item API

Read-only tyre catalogue / price / stock API for Klever customers, with an admin panel and a
customer portal. Built from **PLAN 1 (v2)**.

| | URL (local) | Who |
|---|---|---|
| Customer API | `http://127.0.0.1:8000/api/v1/…` | customer systems (`X-API-Key`) |
| API docs | `http://127.0.0.1:8000/docs` (+ `/docs.postman`, `/docs.openapi`) | customer developers |
| Admin panel | `http://127.0.0.1:8000/admin` | Klever staff (`users`) |
| Customer portal | `http://127.0.0.1:8000/portal` | customer users (`company_users`) |

**Stack:** Laravel 13 · PHP 8.4 · MySQL 8 · Filament 5 (Livewire 4, **Tailwind CSS v4**) · Scribe · Pest.

## How it works (one minute)

- The FTP sender overwrites `storage/app/private/feed/product-tire-wisdom.json` and `stock-tire-wisdom.json` about every 30 minutes.
- `php artisan feed:build` (every minute via the scheduler) waits until an upload has been stable for 60 s, copies it, validates it
  (JSON, required keys, **row-drop safety threshold**), builds a **packed snapshot** in `storage/app/private/feed-cache/`, and switches to it atomically (2 kept for rollback).
- Every API call reads the snapshot (≈85 MB in memory, a filtered page in < 50 ms). Products and stock are **never** stored in MySQL.
- MySQL holds admin data only: users, companies, keys, field settings, request logs, feed build history.

```
app/Feed/            snapshot builder, repository, filter engine (ProductQuery), field whitelist (FieldSet)
app/Http/            API v1 controllers + middleware (key, IP, abuse guard, logging, deprecation)
app/Filament/        admin panel (resources, feed browser, dashboard, settings)
app/Portal/          customer portal (second Filament panel, guard "company")
resources/css/app.css                    The one Tailwind stylesheet (panels, website, docs, error pages)
```

## Local setup (≈ 10 minutes)

Requirements: PHP 8.4 with `pdo_mysql, mbstring, intl, bcmath, zip, gd, fileinfo, sodium`; Composer; Node 22+; MySQL 8.

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
# set DB_* in .env, then:
mysql -uroot -p -e "CREATE DATABASE api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE api_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed          # reference data only (roles, API fields, field profiles)
php artisan admin:create            # your first Super Admin, with your own password
```

Sample feed (contains cost data — **never commit it**): put the two JSON files in `database/sample-feed/`
(`product-tire-wisdom.json`, `stock-tire-wisdom.json`), then:

```bash
php artisan db:seed --class=FeedSampleSeeder
php artisan feed:build --force
php artisan docs:build              # API docs (temporary example account, deleted afterwards)
composer run dev                    # server + queue + scheduler + vite
```

There are **no default logins**: admins are created with `php artisan admin:create`, customer
accounts and their portal users in Admin → Companies (each user gets an email to set their own password).

```bash
curl -H "X-API-Key: <a company key from the portal>" "http://127.0.0.1:8000/api/v1/products?filter[size]=205/55R16&filter[in_stock]=1"
```

> **Windows:** `php artisan pail` needs `pcntl`, which PHP doesn't provide on Windows, so `composer run dev` runs the scheduler instead.
> **Memory:** the snapshot needs `memory_limit` ≥ 256 MB (the code raises it when the host allows). The builder asks for 512 MB.

## Tests and checks

```bash
vendor/bin/pest                                  # 100+ tests on MySQL (api_test)
vendor/bin/pint                                  # code style
php -d memory_limit=2G vendor/bin/phpstan analyse   # Larastan level 6 (with baseline)
```

## Useful commands

| Command | What |
|---|---|
| `php artisan feed:build [--force] [--accept-drop]` | build the snapshot now / bypass the row-drop guard |
| `php artisan usage:summarize --days=7` | rebuild the daily usage roll-up |
| `php artisan alerts:check` | stale feed / database size alerts |
| `php artisan geoip:update` | download GeoLite2 (needs `MAXMIND_*` in `.env`) |
| `php artisan logs:archive` | move month-old logs to CSV (only when enabled in Settings) |

## Production (shared hosting)

One cron entry runs everything (feed build, queue, alerts, roll-ups, backups):

```
* * * * * cd /home/<account>/item-api && php artisan schedule:run >> /dev/null 2>&1
```

Point the (sub)domain's document root to `item-api/public`; give the FTP account access to
`storage/app/private/feed/` only. See PLAN §14 for host requirements and `.github/workflows/deploy.yml`.

See also: [CONTRIBUTING.md](CONTRIBUTING.md) · [RELEASING.md](RELEASING.md) · [CHANGELOG.md](CHANGELOG.md) · [docs/api-changelog.md](docs/api-changelog.md)
