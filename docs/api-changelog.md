# API Changelog

All notable changes to the **customer API contract** are documented here.
Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Versioning: [SemVer](https://semver.org).
The major version is in the URL (`/api/v1`, `/api/v2`); the full version is sent in the `X-API-Version` header.

## [1.3.0] - 2026-12-16
### Added
- `BRAND_NAME` on every product (list, single product and the full download): the brand's full name, e.g. `"MICHELIN"`, next to the brand code `ITBRND`. `null` when the code has no name.

## [1.2.0] - 2026-12-14
### Changed
- **Stock locations per account**: an account set up with certain stock locations gets only those in products, stock rows, `/filters` and the full download; products not stocked there are left out and `STOCK` is the stock at those locations. Accounts with no locations set see every location, as before.
- **Maximum quantity per location**: a location's quantity is never sent above the maximum quantity of the account at that location (100 unless another maximum is set) in stock rows, `STOCK`, `filter[stock]`, `filter[in_stock]` and sorting on stock. `STOCK` is the sum of the account's locations, each up to its maximum.
- The ETag changes when an account's locations or maximum quantities change, so `If-None-Match` never returns stale stock.

## [1.1.1] - 2026-11-28
### Removed
- Stock-location limits per account: every API account sees all locations again (products, stock rows, `/filters`, the full download and `STOCK` cover every location).

## [1.1.0] - 2026-11-28
### Added
- **API v2** (`/api/v2/…`): same endpoints and filters as v1, but only products from **2015 onward** (year = `ITSCAT`) in products, the full download and stock. v1 keeps every product.
- `filter[year]` (`ITSCAT`): one year (`filter[year]=2026`), a range (`filter[year]=2014-2016`, `filter[year][between]=2014,2016`) or `[gte]` / `[lte]`.
- Any number filter accepts a `from-to` range, e.g. `filter[CPRICE1]=300-600`.
- Filter and sort on **any JSON key** of the product file by its own name, e.g. `filter[WPRICE][gte]=500`, `sort=-WPRICE`.
- Accounts can be limited to **stock locations**: products, stock rows, `/filters` warehouse values and the full download only cover those locations.

### Changed
- Products and stock rows are returned **exactly as in the JSON files** (original keys such as `ITCODE`, `ITDESC`, `STKLOC`, original values).
- For accounts limited to stock locations, a product's `STOCK` is the stock at those locations.

## [1.0.0] - 2026-11-14
### Added
- `GET /api/v1/products` with filtering on every visible field, search, multi-field sort, `fields=`, `include=stocks` and pagination (max 500 per page).
- `GET /api/v1/products/{item_code}` with stock per warehouse.
- `GET /api/v1/products/download`: full catalogue as one pre-built gzip file (recommended sync method).
- `GET /api/v1/stock` and `GET /api/v1/stock/{item_code}`: raw stock rows, including items without a product.
- `GET /api/v1/filters`: available filter values with counts, and min/max for number fields.
- `GET /api/v1/me`, `GET /api/v1/me/usage`, `GET /api/v1/feed/status`, `GET /api/v1/changelog`, `GET /api/v1/health`.
- `ETag` / `304 Not Modified` on every data endpoint; `X-Request-Id` on every response.
