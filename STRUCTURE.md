# Project structure

Look In Tyres — Item API, admin panel, customer portal and public website.
Laravel 13 · PHP 8.4 · MySQL · Filament 5 (admin + customer portal) · Tailwind CSS 4 (Vite) · Scribe (API docs) · Pest (tests).

| Part | Address | Code |
|---|---|---|
| Public website (Home, About Us) | `/`, `/about` | `app/Http/Controllers/SiteController.php`, `resources/views/site/` |
| Customer portal (dealers) | `/login`, `/dashboard`, `/product-browser`, `/cart`, `/profile` … | `app/Portal/`, `app/Providers/Filament/PortalPanelProvider.php` |
| Admin panel | `/admin/login`, `/admin` … | `app/Filament/`, `app/Providers/Filament/AdminPanelProvider.php` |
| REST API v1 | `/api/v1/...` (header `X-API-Key`) | `app/Http/Controllers/Api/V1/`, `routes/api.php` |
| API documentation | `/docs`, `/docs.postman`, `/docs.openapi` | `resources/docs/`, `resources/views/scribe/`, `config/scribe.php` |

Product and stock data come from two JSON files (`ITMAST.json`, `ITSTK.json`) uploaded by FTP. They are turned into a
snapshot on disk (never stored in the database) and served exactly as in the files.

---

## Top level

```
.
├── app/                  Application code (see below)
├── bootstrap/            app.php (middleware, routing), providers.php (service + panel providers), cache/
├── config/               Configuration (Laravel + project files: api.php, feed.php, site.php)
├── database/             Migrations, seeders, factories
├── docs/                 api-changelog.md (shown in the API docs)
├── public/               Web root: index.php, .htaccess, robots.txt, images/, build/ (compiled CSS/JS)
├── resources/            Views (Blade), CSS, JS, API-docs intro
├── routes/               web.php, api.php, console.php (scheduler)
├── scripts/              check-api-breaking.sh (CI: detect breaking API changes)
├── storage/              Feed files, snapshots, uploads, backups, logs (not in git)
├── tests/                Pest tests + fixtures
├── vendor/, node_modules/  Composer / npm packages (not in git)
├── .env                  Environment settings (not in git; .env.example is the template)
├── composer.json         PHP packages        package.json   JS packages (Vite, Tailwind, GSAP)
├── vite.config.js        Asset build         phpunit.xml    Test settings
├── phpstan.neon          Static analysis     STRUCTURE.md   This file
└── README.md, CHANGELOG.md, CONTRIBUTING.md, RELEASING.md
```

---

## app/

### app/Feed/ — product & stock feed (JSON files → snapshot, no database)
| File | Purpose |
|---|---|
| `FeedBuilder.php` | Reads `FEED_PRODUCT_PATH` / `FEED_STOCK_PATH`, validates, builds the snapshot (runs every 5 min via `feed:build`) |
| `SnapshotStore.php` | Writes / reads snapshot files in `storage/app/private/feed-cache` |
| `FeedRepository.php` | Loads the current snapshot: products, stock rows, facets, raw rows, stock per location |
| `ProductQuery.php` | Filter / search / sort engine used by the API and the panels (`filter[KEY]`, `sort=-KEY`) |
| `FieldSet.php` | Short filter names (brand → ITBRND, price → WEBPRICE …) and cost keys hidden from staff |
| `FieldCatalogue.php` | List of every JSON key of the product file (admin “API fields”, portal “My fields”) |
| `FullDownload.php` | Pre-built gzip of the whole catalogue (`/api/v1/products/download`), per location set |
| `FeedExport.php` | XLSX / CSV export of the feed browser (same filters as the API) |
| `Transformer.php` | “Mapped” output mode (short field names) — default output is raw JSON |
| `InvalidFeedException.php` | Thrown when an uploaded file is not usable |

### app/Http/
| Path | Purpose |
|---|---|
| `Controllers/Api/V1/ApiController.php` | Shared API helpers: company, locations, fields=, ETag responses, paging |
| `Controllers/Api/V1/ProductController.php` | `/products`, `/products/{code}`, `/products/download` |
| `Controllers/Api/V1/StockController.php` | `/stock`, `/stock/{code}` |
| `Controllers/Api/V1/FilterController.php` | `/filters` (values for dropdowns) |
| `Controllers/Api/V1/AccountController.php` | `/me` (account, usage) |
| `Controllers/Api/HealthController.php` | `/api/v1/health` (public) |
| `Controllers/SiteController.php` | Public website: home and about pages |
| `Controllers/ExportDownloadController.php` | Signed download links for background exports |
| `Controllers/PortalImpersonationController.php` | Admin “Login as” a portal user |
| `Middleware/Api/AuthenticateApiKey.php` | API key check, company active / contract / IP whitelist |
| `Middleware/Api/LogApiRequest.php`, `PrepareApiRequest.php`, `DeprecationHeaders.php` | API logging, request setup, version headers |
| `Middleware/RequireDocsLogin.php` | API docs only for signed-in users |
| `Middleware/ApplyUserTimezone.php`, `SecurityHeaders.php` | Per-user time zone, security / noindex headers |
| `Responses/LoginResponse.php` | After login: dealers → Products page, admins → dashboard |
| `ApiError.php` | Standard JSON error format |

### app/Filament/ — admin panel (`/admin`)
| Path | Purpose |
|---|---|
| `Pages/Dashboard.php` | Admin dashboard (widgets) |
| `Pages/FeedProducts.php`, `Pages/FeedStock.php` | Feed browser: products / stock rows with JSON keys as columns |
| `Pages/ApiFields.php` | Read-only list of JSON keys + short names (no database table) |
| `Pages/Settings.php` | Application settings, feed files in use |
| `Resources/Companies/` | Companies: list (`Tables/`), create / edit form incl. Locations tab, TRN / VAT / trade license + documents (`Schemas/CompanyForm.php`), view (`Schemas/CompanyInfolist.php`), portal users and API usage tabs (`RelationManagers/`), actions (`CompanyActions.php`) |
| `Resources/Users/` | Admin users (Super Admin / Staff) |
| `Resources/FeedBuilds/` | Feed build history, “Rebuild now” |
| `Resources/ApiRequestLogs/` | API call log + charts |
| `Resources/Activities/` | Audit log |
| `Widgets/` | Dashboard charts and stats (calls, feed health, database size) |
| `Support/BrowsesFeed.php` | Shared feed-browser table (admin + portal Product browser) |
| `Support/CompanyDocuments.php` | Certificate uploads next to TRN / VAT / trade license (private disk) |
| `Support/Standard.php` | Shared table / filter / action helpers |
| `Auth/ThrottledLogin.php`, `Auth/EditProfile.php` | Login with lockout; admin profile page |
| `Exports/`, `Imports/` | Excel/CSV export & import classes (users, logs, activities …) |

### app/Portal/ — customer portal (`/`)
| Path | Purpose |
|---|---|
| `Pages/Dashboard.php` | Portal dashboard (`/dashboard`) |
| `Pages/ProductBrowser.php` | Shop-style product list: code, size, unit price (CPRICE1), order qty, add to cart |
| `Pages/Cart.php` | My Cart: quantities, totals, Place order |
| `Pages/ApiKey.php`, `Pages/IpWhitelist.php` | API key (owners), IP whitelist |
| `Pages/MyFields.php` | JSON keys the API returns |
| `Auth/EditMyProfile.php` | Edit My Profile (dealer + company details, documents) |
| `Resources/CompanyUsers/` | Company’s portal users (owners) |
| `Resources/UsageLogs/` | API usage & logs |
| `Widgets/` | Usage chart / stats |
| `Portal.php` | Current portal user / company helpers |

### app/Models/ — database models
| Model | Table |
|---|---|
| `User` | `users` — admin users |
| `Company` | `companies` — dealers (API key, IPs, locations, TRN, VAT, trade license, documents) |
| `CompanyUser` | `company_users` — portal logins (owner / member) |
| `CartItem` | `carts` — shopping cart lines |
| `Order`, `OrderItem` | `orders`, `order_items` — placed orders |
| `ApiRequestLog`, `ApiUsageDaily` | API call log, daily usage summary |
| `FeedBuild` | `feed_builds` — feed build history |
| `Setting` | `settings` — key/value settings |
| `Concerns/HasAudit.php` | created_by / updated_by / deleted_by |

### Other app folders
| Path | Purpose |
|---|---|
| `Support/Cart.php` | Cart logic: add, quantities, stock per location, place order |
| `Support/PortalInvitation.php`, `Notifications/PortalResetPassword.php` | Invitation / password-reset emails for portal users |
| `Support/Settings.php`, `UserTime.php`, `Changelog.php`, `AdminAlert.php`, `CompanyEvents.php`, `DatabaseSize.php` | Settings cache, time zones, API changelog, alerts, company emails, DB size |
| `Console/Commands/` | `feed:build`, `docs:build`, `admin:create`, `alerts:check`, `usage:summarize`, `logs:archive`, `geoip:update` |
| `Mail/` | Admin alert and company notice emails |
| `Jobs/ExportFeedJob.php` | Large exports in the background |
| `Reports/UsageReport.php` | Usage statistics |
| `Logging/ApiRequestLogger.php` | API request logging |
| `Exceptions/ApiException.php` | API errors (code + message + HTTP status) |
| `Providers/AppServiceProvider.php` | App bindings (feed, login response), audit columns |
| `Providers/Filament/AdminPanelProvider.php`, `PortalPanelProvider.php` | Panel setup: paths, colours (brand red), logo, menus |

---

## config/ (project files)
| File | Purpose |
|---|---|
| `feed.php` | Feed file paths (from `.env`), build settings, stale alert |
| `api.php` | Output mode (raw / mapped), paging, currency, version |
| `site.php` | Website contact details (address, phone, email) |
| `scribe.php` | API documentation generator |
| `auth.php` | Guards: `web` (admin) and `company` (portal) + password brokers |

---

## database/
| Path | Purpose |
|---|---|
| `migrations/2026_11_13_140000_create_item_api_tables.php` | Core tables: companies, company_users, API logs, usage, feed builds, settings |
| `migrations/2026_11_25_120000_drop_api_fields_and_field_profiles.php` | Removes old field tables (backup first) |
| `migrations/2026_11_27_100000_add_allowed_locations_to_companies.php` | Company stock locations |
| `migrations/2026_11_27_120000_create_orders_and_order_items_tables.php` | Orders |
| `migrations/2026_11_27_140000_add_profile_fields.php` | First / last name, WhatsApp, TRN, trade license, emirate |
| `migrations/2026_11_27_150000_add_vat_number_to_companies.php` | VAT number |
| `migrations/2026_11_27_160000_add_company_documents.php` | Document file paths |
| `migrations/2026_11_27_170000_create_carts_table.php` | Shopping cart table |
| `seeders/DatabaseSeeder.php` | Roles + system user |

---

## resources/
```
resources/
├── css/        app.css (error pages), landing.css (website), docs.css (API docs), filament/admin/theme.css (both panels)
├── js/         landing.js (website motion, GSAP), docs.js (API docs), app.js
├── docs/       intro.md — API docs introduction
└── views/
    ├── site/       layout.blade.php (header + footer), home.blade.php, about.blade.php
    ├── portal/     pages/cart, api-key, ip-whitelist; impersonation banner
    ├── filament/   brand-logo, feed browser page, item / JSON pop-ups
    ├── errors/     401, 403, 404, 419, 429, 500, 503 + layout
    ├── mail/       admin-alert, company-notice
    ├── scribe/     generated API docs page
    └── vendor/scribe/  API docs theme
```

---

## storage/ (on the server, not in git)
| Path | Purpose |
|---|---|
| `app/private/feed/` | Uploaded feed files `ITMAST.json`, `ITSTK.json` (path set in `.env`) |
| `app/private/feed-cache/` | Built snapshots + full-download gzip files |
| `app/private/feed-work/` | Working copies and build state |
| `app/private/company-documents/` | TRN / VAT / trade license certificates (private) |
| `app/private/exports/` | Export files (kept 7 days) |
| `app/private/backups/` | Database backups taken before migrations |
| `app/private/scribe/` | Postman collection + OpenAPI file for the docs |
| `logs/laravel.log` | Application log |

---

## tests/
Pest feature tests (`tests/Feature/`): API, raw output, locations, feed builder, admin panel, portal, cart, orders table,
tables (sorting), charts, time zones, error pages. Fixtures: `tests/Fixtures/product.json`, `stock.json`.

Run: `php vendor/bin/pest`

---

## Common commands
| Command | What it does |
|---|---|
| `composer run dev` | Local server + queue + scheduler + Vite |
| `npm run build` | Build CSS / JS into `public/build` |
| `php artisan migrate` | Database changes |
| `php artisan feed:build` | Rebuild the feed snapshot (also every 5 minutes by cron) |
| `php artisan docs:build` | Regenerate the API docs |
| `php artisan admin:create` | Create / reset a Super Admin |
| `php vendor/bin/pest` | Run the tests |

Live server: one cron entry runs `php artisan schedule:run` every minute; files are deployed by FTP. The web root is the
project folder, and its `.htaccess` sends all requests to `public/`.
