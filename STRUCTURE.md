# Project structure — every file

Look In Tyres — Item API, admin panel, customer portal and public website.
Laravel 13 · PHP 8.4 · MySQL · Filament 5 · Tailwind CSS 4 (Vite) · Scribe · Pest.

| Part | Address | Main code |
|---|---|---|
| Public website | `/`, `/about-us` | `app/Http/Controllers/SiteController.php`, `resources/views/site/` |
| Customer portal | `/login`, `/dashboard`, `/product-browser`, `/cart`, `/profile` | `app/Portal/` |
| Admin panel | `/admin/login`, `/admin` | `app/Filament/` |
| REST API v1 | `/api/v1/...` (header `X-API-Key`) | `app/Http/Controllers/Api/V1/` |
| API docs | `/docs` | `resources/docs/`, `resources/views/scribe/` |

Listed: 292 files tracked in git (generated from `git ls-files`). Not listed: `vendor/`, `node_modules/`,
`public/build/` (compiled CSS/JS), `.env` and runtime files in `storage/`.

## Root files

| File | Description |
|---|---|
| `.editorconfig` | Editor settings (indentation, line endings) |
| `.env.example` | Template for .env (copy to .env and fill in DB, mail, feed paths, APP_URL) |
| `.gitattributes` | Git line-ending / diff settings |
| `.gitignore` | Files git ignores (vendor, node_modules, .env, storage contents, public/build) |
| `.release-please-manifest.json` | Current version for release-please |
| `CHANGELOG.md` | Project change log (releases) |
| `CONTRIBUTING.md` | How to contribute: branches, commits, tests |
| `README.md` | Project overview and setup |
| `RELEASING.md` | How a release is made |
| `STRUCTURE.md` | This file: every file and folder explained |
| `artisan` | Laravel command-line entry (php artisan …) |
| `commitlint.config.cjs` | Commit message rules (conventional commits) |
| `composer.json` | PHP packages (Laravel, Filament, Scribe, Pest …) |
| `composer.lock` | Exact PHP package versions |
| `package-lock.json` | Exact JS package versions |
| `package.json` | JS packages and scripts (Vite, Tailwind CSS, GSAP) |
| `phpstan-baseline.neon` | Known static-analysis findings (baseline) |
| `phpstan.neon` | Static analysis (Larastan) settings |
| `phpunit.xml` | Test settings (test database, env values for tests) |
| `release-please-config.json` | release-please settings (automatic changelog / version) |
| `vite.config.js` | Asset build: CSS/JS entry points compiled to public/build |

## `.github/` — GitHub: CI workflows and templates

### `.github/`

| File | Description |
|---|---|
| `CODEOWNERS` | Who reviews which files |
| `pull_request_template.md` | Pull request checklist |

### `.github/ISSUE_TEMPLATE/`

| File | Description |
|---|---|
| `bug.md` | Bug report template |
| `feature.md` | Feature request template |

### `.github/workflows/`

| File | Description |
|---|---|
| `ci.yml` | CI: tests, static analysis, code style, API breaking-change check |
| `deploy.yml` | Deployment workflow |
| `release-please.yml` | Creates release PRs / tags |

## `app/` — Application code

### `app/Console/Commands/` — Artisan commands (run by the scheduler or by hand)

| File | Description |
|---|---|
| `AdminCreate.php` | php artisan admin:create — create or reset a Super Admin |
| `DocsBuild.php` | php artisan docs:build — generate the API docs (Scribe) with a temporary example account |
| `FeedBuild.php` | php artisan feed:build — build the feed snapshot from the JSON files (every 5 min) |
| `GeoIpUpdate.php` | php artisan geoip:update — refresh the IP-to-country database |
| `HealthAlerts.php` | php artisan alerts:check — email admins when the feed is stale or the DB grows |
| `LogsArchive.php` | php artisan logs:archive — move old API logs out of the main table |
| `UsageSummarize.php` | php artisan usage:summarize — daily API usage totals per company |

### `app/Exceptions/`

| File | Description |
|---|---|
| `ApiException.php` | API error with code, message and HTTP status (e.g. INVALID_FILTER 422) |

### `app/Feed/` — Product & stock feed: JSON files → snapshot (never stored in the database)

| File | Description |
|---|---|
| `FeedBuilder.php` | Reads FEED_PRODUCT_PATH / FEED_STOCK_PATH, checks the upload is complete and valid, builds the snapshot |
| `FeedExport.php` | XLSX / CSV export of products with the same filters as the API |
| `FeedRepository.php` | Current snapshot: products, stock rows, facets, raw JSON rows, stock per location |
| `FieldCatalogue.php` | Every JSON key of the product file (admin “API fields”, portal “My fields”) |
| `FieldSet.php` | Short filter names (brand → ITBRND, price → WEBPRICE …) and cost keys hidden from staff |
| `FullDownload.php` | Pre-built gzip of the whole catalogue (/api/v1/products/download), per location set |
| `InvalidFeedException.php` | Thrown when an uploaded feed file is not usable |
| `ProductQuery.php` | Filter / search / sort / paging engine (filter[KEY], sort=-KEY, warehouse limits) |
| `SnapshotStore.php` | Writes / reads snapshot files in storage/app/private/feed-cache |
| `Transformer.php` | Optional “mapped” output with short field names (default output is the raw JSON) |

### `app/Filament/Auth/`

| File | Description |
|---|---|
| `EditProfile.php` | Admin profile page (name, email, password, time zone) |
| `ThrottledLogin.php` | Login page for both panels: 5 tries, then 15-minute lockout |

### `app/Filament/Exports/`

| File | Description |
|---|---|
| `ActivityExporter.php` | Export of the audit log |
| `ApiRequestLogExporter.php` | Export of API call logs |
| `BaseExporter.php` | Shared export behaviour (file names, filters sheet) |
| `CompanyUserExporter.php` | Export of portal users (used by the portal Users page) |
| `FeedBuildExporter.php` | Export of feed build history |
| `UserExporter.php` | Export of admin users |

### `app/Filament/Imports/`

| File | Description |
|---|---|
| `BaseImporter.php` | Shared import behaviour |
| `CompanyUserImporter.php` | Import of portal users (portal Users page) |
| `UserImporter.php` | Import of admin users |

### `app/Filament/Pages/`

| File | Description |
|---|---|
| `ApiFields.php` | Admin “API fields”: read-only list of JSON keys + short names (no database table) |
| `Dashboard.php` | Admin dashboard (/admin) with widgets |
| `FeedProducts.php` | Admin feed browser: products, columns = JSON keys of the file |
| `FeedStock.php` | Admin feed browser: stock rows (ITCODE, STKLOC, STOCK …), orphans |
| `Settings.php` | Admin settings page (support email, alerts, feed files in use) |

### `app/Filament/Resources/Activities/`

| File | Description |
|---|---|
| `ActivityResource.php` | Audit log list (who changed what) |

### `app/Filament/Resources/Activities/Pages/`

| File | Description |
|---|---|
| `ListActivities.php` | Audit log page |

### `app/Filament/Resources/ApiRequestLogs/`

| File | Description |
|---|---|
| `ApiRequestLogResource.php` | API call log |

### `app/Filament/Resources/ApiRequestLogs/Pages/`

| File | Description |
|---|---|
| `ListApiRequestLogs.php` | API call log page |

### `app/Filament/Resources/ApiRequestLogs/Tables/`

| File | Description |
|---|---|
| `ApiRequestLogsTable.php` | API call log table: columns, filters |

### `app/Filament/Resources/ApiRequestLogs/Widgets/`

| File | Description |
|---|---|
| `ApiLogCallsChart.php` | Chart: successful vs error calls |
| `CompanyCallsChart.php` | Chart: calls per company |

### `app/Filament/Resources/Companies/`

| File | Description |
|---|---|
| `CompanyActions.php` | Company actions: view / regenerate API key, preview response, login as, notices |
| `CompanyResource.php` | Companies (dealers) resource definition |

### `app/Filament/Resources/Companies/Pages/`

| File | Description |
|---|---|
| `CreateCompany.php` | Create company page (generates the API key) |
| `EditCompany.php` | Edit company page |
| `ListCompanies.php` | Companies list page |
| `ViewCompany.php` | Company view page with actions and tabs |

### `app/Filament/Resources/Companies/RelationManagers/`

| File | Description |
|---|---|
| `RequestLogsRelationManager.php` | Company “API usage” tab |
| `UsersRelationManager.php` | Company “Portal users” tab: add user, invite, edit |

### `app/Filament/Resources/Companies/Schemas/`

| File | Description |
|---|---|
| `CompanyForm.php` | Company form: details, TRN / VAT / trade license + documents, address, API access, Locations, notes |
| `CompanyInfolist.php` | Company view: details, documents, API key, contract, IPs, locations |

### `app/Filament/Resources/Companies/Tables/`

| File | Description |
|---|---|
| `CompaniesTable.php` | Companies list: columns (TRN, VAT, license, emirate …), filters |

### `app/Filament/Resources/Companies/Widgets/`

| File | Description |
|---|---|
| `CompanyUsageChart.php` | Chart on the company page: its API calls |

### `app/Filament/Resources/FeedBuilds/`

| File | Description |
|---|---|
| `FeedBuildResource.php` | Feed build history + “Rebuild now” / roll back |

### `app/Filament/Resources/FeedBuilds/Pages/`

| File | Description |
|---|---|
| `ListFeedBuilds.php` | Feed builds page |

### `app/Filament/Resources/Users/`

| File | Description |
|---|---|
| `UserResource.php` | Admin users (Super Admin / Staff): form, table |

### `app/Filament/Resources/Users/Pages/`

| File | Description |
|---|---|
| `ManageUsers.php` | Admin users page |

### `app/Filament/Support/`

| File | Description |
|---|---|
| `BrowsesFeed.php` | Shared feed-browser table (admin Feed products + portal Product browser): records, filters, export |
| `CompanyDocuments.php` | TRN / VAT / trade license certificate uploads (private disk) and download links |
| `Standard.php` | Shared table, filter, action and audit-column helpers |

### `app/Filament/Widgets/`

| File | Description |
|---|---|
| `ApiCallsChart.php` | Dashboard chart: API calls per day |
| `ApiStats.php` | Dashboard stats: calls, errors, companies |
| `BreakdownChart.php` | Dashboard chart: calls by endpoint / company |
| `CallsChart.php` | Calls and errors line chart |
| `DatabaseSize.php` | Dashboard: database size |
| `FeedHealth.php` | Dashboard: feed freshness and last build |

### `app/Http/` — Controllers, middleware, responses

| File | Description |
|---|---|
| `ApiError.php` | Standard JSON error body for the API |

### `app/Http/Controllers/`

| File | Description |
|---|---|
| `Controller.php` | Base controller |
| `ExportDownloadController.php` | Signed download links for background exports (7 days) |
| `PortalImpersonationController.php` | Admin “Login as” a portal user and back |
| `SiteController.php` | Public website: home (/) and about (/about-us; /about redirects) |

### `app/Http/Controllers/Api/`

| File | Description |
|---|---|
| `HealthController.php` | GET /api/v1/health (public status) |

### `app/Http/Controllers/Api/V1/`

| File | Description |
|---|---|
| `AccountController.php` | GET /api/v1/me — account, limits and usage |
| `ApiController.php` | Base API controller: company, locations, fields=, ETag / 304, paging |
| `FilterController.php` | GET /api/v1/filters — values and ranges for filters |
| `ProductController.php` | GET /api/v1/products, /products/{code}, /products/download |
| `StockController.php` | GET /api/v1/stock, /stock/{code} |

### `app/Http/Middleware/`

| File | Description |
|---|---|
| `ApplyUserTimezone.php` | Shows dates in the signed-in user’s time zone |
| `RequireDocsLogin.php` | API docs only for signed-in users (others → /login) |
| `SecurityHeaders.php` | Security and noindex headers |

### `app/Http/Middleware/Api/`

| File | Description |
|---|---|
| `AuthenticateApiKey.php` | Checks X-API-Key, company active, contract dates, IP whitelist |
| `DeprecationHeaders.php` | API version / deprecation headers |
| `LogApiRequest.php` | Logs every API call |
| `PrepareApiRequest.php` | JSON responses, request id, timing |

### `app/Http/Responses/`

| File | Description |
|---|---|
| `LoginResponse.php` | After login: dealers → Products page, admins → dashboard |

### `app/Jobs/`

| File | Description |
|---|---|
| `ExportFeedJob.php` | Large exports in the background; notification with download link |

### `app/Logging/`

| File | Description |
|---|---|
| `ApiRequestLogger.php` | Writes API log rows |

### `app/Mail/`

| File | Description |
|---|---|
| `AdminAlertMail.php` | Alert email to admins (feed stale, DB size …) |
| `CompanyNoticeMail.php` | Email to a company (key regenerated, IPs changed …) |

### `app/Models/` — Database models (one per table)

| File | Description |
|---|---|
| `ApiRequestLog.php` | Table api_request_logs — one row per API call |
| `ApiUsageDaily.php` | Table api_usage_daily — daily totals per company |
| `CartItem.php` | Table carts — one shopping-cart line (company, item, qty, price, VAT) |
| `Company.php` | Table companies — dealer: API key, IPs, locations, TRN, VAT, trade license, documents |
| `CompanyUser.php` | Table company_users — portal login (owner / member), portal access rules |
| `FeedBuild.php` | Table feed_builds — feed build history |
| `Order.php` | Table orders — placed order (number, status, totals, delivery) |
| `OrderItem.php` | Table order_items — order line |
| `Setting.php` | Table settings — key / value settings |
| `User.php` | Table users — admin user (Super Admin / Staff) |

### `app/Models/Concerns/`

| File | Description |
|---|---|
| `HasAudit.php` | Fills created_by / updated_by / deleted_by |

### `app/Notifications/`

| File | Description |
|---|---|
| `PortalResetPassword.php` | Invitation / password-reset email for portal users |

### `app/Portal/` — Customer portal (site root: /login, /dashboard, /product-browser, /cart …)

| File | Description |
|---|---|
| `Portal.php` | Helpers: current portal user / company / impersonation |

### `app/Portal/Auth/`

| File | Description |
|---|---|
| `EditMyProfile.php` | Portal “Edit My Profile”: dealer + company details, password, documents |

### `app/Portal/Pages/`

| File | Description |
|---|---|
| `ApiKey.php` | Portal: view / copy / regenerate the API key (owners) |
| `Cart.php` | Portal “My Cart”: quantities, remove, totals, Place order |
| `Dashboard.php` | Portal dashboard (/dashboard) |
| `IpWhitelist.php` | Portal: manage allowed IPs (owners) |
| `MyFields.php` | Portal: JSON keys the API returns |
| `ProductBrowser.php` | Portal Product browser: code, size, unit price (CPRICE1), order qty, add to cart |

### `app/Portal/Resources/CompanyUsers/`

| File | Description |
|---|---|
| `CompanyUserResource.php` | Portal: the company’s users (owners; reachable at /users) |

### `app/Portal/Resources/CompanyUsers/Pages/`

| File | Description |
|---|---|
| `ManageCompanyUsers.php` | Portal users page |

### `app/Portal/Resources/UsageLogs/`

| File | Description |
|---|---|
| `UsageLogResource.php` | Portal: the company’s API calls |

### `app/Portal/Resources/UsageLogs/Pages/`

| File | Description |
|---|---|
| `ListUsageLogs.php` | Portal API usage page |

### `app/Portal/Resources/UsageLogs/Widgets/`

| File | Description |
|---|---|
| `UsageCallsChart.php` | Portal chart: the company’s calls |

### `app/Portal/Widgets/`

| File | Description |
|---|---|
| `UsageChart.php` | Portal dashboard chart |
| `UsageStats.php` | Portal dashboard stats |

### `app/Providers/`

| File | Description |
|---|---|
| `AppServiceProvider.php` | App bindings (feed, login response), audit-column macros |

### `app/Providers/Filament/`

| File | Description |
|---|---|
| `AdminPanelProvider.php` | Admin panel: /admin, brand colours, logo, menu, widgets |
| `PortalPanelProvider.php` | Customer portal: site root, login, profile, menu (Profile, Cart …) |

### `app/Reports/`

| File | Description |
|---|---|
| `UsageReport.php` | Usage statistics (calls, errors, per day) |

### `app/Support/` — Shared helpers and business logic

| File | Description |
|---|---|
| `AdminAlert.php` | Sends admin alerts |
| `Cart.php` | Cart logic: add, quantities, stock per location, place order (→ orders) |
| `Changelog.php` | API changelog shown in the docs |
| `CompanyEvents.php` | Emails / logs for company changes |
| `DatabaseSize.php` | Database size check |
| `PortalInvitation.php` | Sends the portal invitation link (set your password, 48 h) |
| `Settings.php` | Cached application settings |
| `UserTime.php` | Time-zone list and date formatting per user |

## `bootstrap/` — App bootstrapping

### `bootstrap/`

| File | Description |
|---|---|
| `app.php` | App setup: routing, middleware, exception handling |
| `providers.php` | Service providers incl. Admin and Portal panels |

### `bootstrap/cache/`

| File | Description |
|---|---|
| `.gitignore` | Keeps the cache folder (cached config / packages, not in git) |

## `config/` — Configuration

### `config/`

| File | Description |
|---|---|
| `activitylog.php` | Audit log settings |
| `api.php` | API: output mode (raw), paging, currency, version, rate limits |
| `app.php` | App name, URL, time zone (Asia/Dubai), locale |
| `auth.php` | Guards web (admin) and company (portal), user providers, password brokers |
| `backup.php` | Database / .env backups |
| `cache.php` | Cache store |
| `database.php` | Database connections (MySQL) |
| `feed.php` | Feed file paths (.env), build / safety settings, stale alert |
| `filesystems.php` | Disks: local (private, storage/app/private), public |
| `logging.php` | Log channels |
| `mail.php` | Mail (SMTP) settings |
| `permission.php` | Roles / permissions (Super Admin, Staff) |
| `queue.php` | Queue (database driver, run by the scheduler) |
| `scribe.php` | API documentation generator settings |
| `services.php` | Third-party services |
| `session.php` | Session settings |
| `site.php` | Public website contact details (address, phone, email) |

## `database/` — Migrations, seeders, factories

### `database/`

| File | Description |
|---|---|
| `.gitignore` | Ignores local SQLite files |

### `database/factories/`

| File | Description |
|---|---|
| `UserFactory.php` | Test data factory for admin users |

### `database/migrations/`

| File | Description |
|---|---|
| `0001_01_01_000000_create_users_table.php` | users, password_reset_tokens, sessions |
| `0001_01_01_000001_create_cache_table.php` | cache, cache_locks |
| `0001_01_01_000002_create_jobs_table.php` | jobs, job_batches, failed_jobs (queue) |
| `2026_11_13_135221_create_permission_tables.php` | roles / permissions tables |
| `2026_11_13_135222_create_activity_log_table.php` | activity_log (audit) |
| `2026_11_13_140000_create_item_api_tables.php` | companies, company_users, API logs, usage, feed_builds, settings … |
| `2026_11_13_180141_create_imports_table.php` | imports (Filament import jobs) |
| `2026_11_13_180142_create_exports_table.php` | exports (Filament export jobs) |
| `2026_11_13_180143_create_failed_import_rows_table.php` | failed_import_rows |
| `2026_11_13_180144_create_notifications_table.php` | notifications (panel bell) |
| `2026_11_14_120000_add_timezone_to_users.php` | timezone column for admin and portal users |
| `2026_11_25_120000_drop_api_fields_and_field_profiles.php` | Removes api_fields / field profiles (backup to storage first) |
| `2026_11_27_100000_add_allowed_locations_to_companies.php` | companies.allowed_locations (STKLOC codes) |
| `2026_11_27_120000_create_orders_and_order_items_tables.php` | orders, order_items |
| `2026_11_27_140000_add_profile_fields.php` | first / last name, WhatsApp; TRN, trade license + expiry, emirate |
| `2026_11_27_150000_add_vat_number_to_companies.php` | companies.vat_number |
| `2026_11_27_160000_add_company_documents.php` | companies trn_document, vat_document, trade_license_document |
| `2026_11_27_170000_create_carts_table.php` | carts (moves old “cart” orders into it) |

### `database/seeders/`

| File | Description |
|---|---|
| `DatabaseSeeder.php` | Roles and the system user |
| `FeedSampleSeeder.php` | Sample feed data for local testing |

## `docs/` — Project documents

### `docs/`

| File | Description |
|---|---|
| `api-changelog.md` | API changelog (shown at the end of the API docs) |

## `public/` — Web root (index.php, images, compiled assets in build/)

### `public/`

| File | Description |
|---|---|
| `.htaccess` | Apache rules: send requests to index.php, security / noindex headers |
| `favicon.ico` | Browser tab icon (fallback) |
| `index.php` | Web entry point |
| `robots.txt` | Disallow all search engines |

### `public/images/`

| File | Description |
|---|---|
| `favicon.svg` | Browser tab icon |
| `klever-logo-white.svg` | Old Klever logo (white), no longer used on pages |
| `klever-logo.svg` | Old Klever logo, no longer used on pages |
| `logo.png` | Look In Tyres logo (site, panels, docs, errors) |

### `public/images/about/`

| File | Description |
|---|---|
| `chess.jpg` | About page: Our Values image |
| `hero.webp` | About page: hero (sunset highway with tyres) |
| `team.jpg` | About page: Who We Are illustration (Vecteezy) |

### `public/images/home/`

| File | Description |
|---|---|
| `hero-racks.jpg` | Home page: hero (tyre warehouse) |
| `phone.png` | Home page: phone mockup |

### `public/vendor/scribe/css/`

| File | Description |
|---|---|
| `theme-default.print.css` | API docs print styles (Scribe) |
| `theme-default.style.css` | API docs default styles (Scribe) |

### `public/vendor/scribe/images/`

| File | Description |
|---|---|
| `navbar.png` | API docs image (Scribe) |

### `public/vendor/scribe/js/`

| File | Description |
|---|---|
| `theme-default-5.11.0.js` | API docs script (Scribe) |
| `tryitout-5.11.0.js` | API docs “Try it out” script (Scribe) |

## `resources/` — Views, CSS, JS, docs text

### `resources/css/`

| File | Description |
|---|---|
| `app.css` | Styles for the error pages |
| `docs.css` | Styles for the API docs (Tailwind, brand colours) |
| `landing.css` | Website styles: Tailwind + brand colour tokens |

### `resources/css/filament/admin/`

| File | Description |
|---|---|
| `theme.css` | Theme for both panels (brand colours, profile boxes, upload pairs) |

### `resources/docs/`

| File | Description |
|---|---|
| `intro.md` | API docs introduction (auth, filters, JSON keys) |

### `resources/js/`

| File | Description |
|---|---|
| `app.js` | Default JS entry |
| `bootstrap.js` | Axios setup |
| `docs.js` | API docs behaviour (tabs, sidebar, try it out) |
| `landing.js` | Website motion (GSAP: reveals, parallax) + mobile menu |

### `resources/views/errors/`

| File | Description |
|---|---|
| `401.blade.php` | Error page: not logged in |
| `403.blade.php` | Error page: no access |
| `404.blade.php` | Error page: not found / expired link |
| `419.blade.php` | Error page: session expired |
| `429.blade.php` | Error page: too many requests |
| `500.blade.php` | Error page: server error |
| `503.blade.php` | Error page: maintenance |
| `layout.blade.php` | Shared error page layout (logo, buttons) |

### `resources/views/filament/`

| File | Description |
|---|---|
| `brand-logo.blade.php` | Logo in both panels (+ “Customer Portal” badge) |

### `resources/views/filament/components/`

| File | Description |
|---|---|
| `feed-item-json.blade.php` | Admin feed browser “View”: item as JSON keys + stock rows |
| `feed-item.blade.php` | Item pop-up with short field names (mapped mode) |
| `json.blade.php` | Pretty JSON block (API response preview) |
| `secret.blade.php` | Show / copy a secret (API key) |

### `resources/views/filament/pages/`

| File | Description |
|---|---|
| `feed-browser.blade.php` | Feed browser page (summary line + table) |
| `settings.blade.php` | Admin settings page |
| `simple-table.blade.php` | Page with just a table (API fields, My fields) |

### `resources/views/mail/`

| File | Description |
|---|---|
| `admin-alert.blade.php` | Admin alert email |
| `company-notice.blade.php` | Company notice email |

### `resources/views/portal/`

| File | Description |
|---|---|
| `impersonation-banner.blade.php` | “Viewing as …” banner during admin login-as |

### `resources/views/portal/pages/`

| File | Description |
|---|---|
| `api-key.blade.php` | Portal API key page |
| `cart.blade.php` | Portal cart page (table + totals box) |
| `ip-whitelist.blade.php` | Portal IP whitelist page |

### `resources/views/scribe/`

| File | Description |
|---|---|
| `index.blade.php` | Generated API docs page (php artisan docs:build) |

### `resources/views/site/`

| File | Description |
|---|---|
| `about.blade.php` | About Us page |
| `home.blade.php` | Home page |
| `layout.blade.php` | Website layout: header, menu, footer |

### `resources/views/vendor/scribe/components/`

| File | Description |
|---|---|
| `field-details.blade.php` | API docs: parameter details |

### `resources/views/vendor/scribe/components/badges/`

| File | Description |
|---|---|
| `auth.blade.php` | API docs: “requires authentication” badge |
| `base.blade.php` | API docs: badge base |
| `deprecated.blade.php` | API docs: deprecated badge |
| `http-method.blade.php` | API docs: GET / POST badge |

### `resources/views/vendor/scribe/themes/default/`

| File | Description |
|---|---|
| `endpoint.blade.php` | API docs: one endpoint |
| `groups.blade.php` | API docs: endpoint groups |
| `index.blade.php` | API docs: page layout |
| `sidebar.blade.php` | API docs: sidebar |

## `routes/` — Route files

### `routes/`

| File | Description |
|---|---|
| `api.php` | API routes: /api/v1/... (key, rate limit, logging middleware) |
| `console.php` | Scheduler: feed build (5 min), queue, alerts, usage, backups, clean-ups |
| `web.php` | Website routes (/, /about-us), old /portal redirects, login-as, exports, docs prefill |

## `scripts/` — Helper scripts

### `scripts/`

| File | Description |
|---|---|
| `check-api-breaking.sh` | CI: compares OpenAPI files to detect breaking API changes |

## `storage/` — Runtime files (feed, snapshots, uploads, backups, logs) — contents not in git

### `storage/app/`

| File | Description |
|---|---|
| `.gitignore` | Keeps the folder; contents not in git |

### `storage/app/private/`

| File | Description |
|---|---|
| `.gitignore` | Private files: feed/, feed-cache/, company-documents/, exports/, backups/, scribe/ |

### `storage/app/public/`

| File | Description |
|---|---|
| `.gitignore` | Public files (linked from public/storage) |

### `storage/framework/`

| File | Description |
|---|---|
| `.gitignore` | Framework files |

### `storage/framework/cache/`

| File | Description |
|---|---|
| `.gitignore` | File cache |

### `storage/framework/cache/data/`

| File | Description |
|---|---|
| `.gitignore` | File cache data |

### `storage/framework/sessions/`

| File | Description |
|---|---|
| `.gitignore` | Session files |

### `storage/framework/testing/`

| File | Description |
|---|---|
| `.gitignore` | Test files |

### `storage/framework/views/`

| File | Description |
|---|---|
| `.gitignore` | Compiled Blade views |

### `storage/logs/`

| File | Description |
|---|---|
| `.gitignore` | Logs (laravel.log) |

## `tests/` — Pest tests

### `tests/`

| File | Description |
|---|---|
| `Pest.php` | Test helpers (test feed, companies with keys, users) |
| `TestCase.php` | Base test case |

### `tests/Feature/`

| File | Description |
|---|---|
| `AdminPanelTest.php` | Admin pages, roles, companies, API key, documents, settings |
| `ApiTest.php` | API keys, IP whitelist, filters, sorting, paging, ETag, logging |
| `CartTest.php` | Cart: add, merge, stock limit, quantity, remove, place order |
| `ChartsTest.php` | Charts on admin and portal pages |
| `ErrorPagesTest.php` | Error pages render their message |
| `FeedBuilderTest.php` | Feed build: stability wait, half uploads, rollback, downloads |
| `FeedPathTest.php` | Feed file paths from .env |
| `LocationsTest.php` | Company locations: products, stock, filters, download, STOCK per location |
| `OrdersTableTest.php` | orders / order_items tables |
| `PortalTest.php` | Customer portal: pages, login, invitation, profile, product browser, docs |
| `RawOutputTest.php` | API returns rows exactly as in the JSON files |
| `TablesTest.php` | Every table column sorts; paging |
| `UserTimezoneTest.php` | Per-user time zone |

### `tests/Fixtures/`

| File | Description |
|---|---|
| `product.json` | Sample product file for tests |
| `stock.json` | Sample stock file for tests |

## Runtime folders on the server (not in git)

| Path | Holds |
|---|---|
| `storage/app/private/feed/` | Uploaded feed files ITMAST.json, ITSTK.json (path set in .env) |
| `storage/app/private/feed-cache/` | Built snapshots and full-download gzip files |
| `storage/app/private/feed-work/` | Working copies of the feed files and build state |
| `storage/app/private/company-documents/` | Uploaded TRN / VAT / trade license certificates |
| `storage/app/private/exports/` | Export files (deleted after 7 days) |
| `storage/app/private/backups/` | Backups taken before database migrations |
| `storage/app/private/scribe/` | Postman collection and OpenAPI file for the docs |
| `storage/logs/laravel.log` | Application log |
| `public/build/` | Compiled CSS / JS (npm run build) + manifest.json |
| `vendor/` | PHP packages (composer install) |
| `.env` | Environment settings (database, mail, feed paths, APP_URL) |

## Common commands

| Command | What it does |
|---|---|
| `composer run dev` | Local server + queue + scheduler + Vite |
| `npm run build` | Build CSS / JS into public/build |
| `php artisan migrate` | Apply database changes |
| `php artisan feed:build` | Rebuild the feed snapshot (also every 5 min by cron) |
| `php artisan docs:build` | Regenerate the API docs |
| `php artisan admin:create` | Create / reset a Super Admin |
| `php vendor/bin/pest` | Run the tests |
