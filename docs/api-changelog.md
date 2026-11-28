# API Changelog

All notable changes to the **customer API contract** are documented here.
Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Versioning: [SemVer](https://semver.org).
The major version is in the URL (`/api/v1`, `/api/v2`); the full version is sent in the `X-API-Version` header.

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
