# API Changelog

All notable changes to the **customer API contract** are documented here.
Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Versioning: [SemVer](https://semver.org).
The major version is in the URL (`/api/v1`); the full version is sent in the `X-API-Version` header.

## [1.0.0] - 2026-11-14
### Added
- `GET /api/v1/products` with filtering on every visible field, search, multi-field sort, `fields=`, `include=stocks` and pagination (max 500 per page).
- `GET /api/v1/products/{item_code}` with stock per warehouse.
- `GET /api/v1/products/download`: full catalogue as one pre-built gzip file (recommended sync method).
- `GET /api/v1/stock` and `GET /api/v1/stock/{item_code}`: raw stock rows, including items without a product.
- `GET /api/v1/filters`: available filter values with counts, and min/max for number fields.
- `GET /api/v1/me`, `GET /api/v1/me/usage`, `GET /api/v1/feed/status`, `GET /api/v1/changelog`, `GET /api/v1/health`.
- `ETag` / `304 Not Modified` on every data endpoint; `X-Request-Id` on every response.
