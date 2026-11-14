# Contributing

## Branches (PLAN §10.4)

- `main` = production (protected, 2 approvals) · `develop` = staging (protected, 1 approval)
- Work on `feature/<ticket>-short-name`, `fix/…`, `hotfix/…`
- Features/fixes → PR into `develop` (auto-deploys to staging). Release PR `develop` → `main` deploys production.
- Hotfixes branch from `main` and are merged back into both.
- **Squash merge only.** The PR title becomes the commit, so it must be a Conventional Commit (checked by CI). No force pushes.

## Commit / PR titles

```
feat(api): multi-warehouse filter        → Added (internal + customer API changelog), MINOR
fix(portal): export timezone             → Fixed, PATCH
feat(api)!: rename price field           → BREAKING: new /v2, MAJOR
chore: / refactor: / test: / ci:         → not in the changelog
```

Scopes: `api`, `admin`, `portal`, `feed`, `docs`, `deps`, `ci`. Only `(api)` reaches customers.

## Before opening a PR

```bash
vendor/bin/pint && php -d memory_limit=2G vendor/bin/phpstan analyse && vendor/bin/pest
```

- API changes: update the controller docblocks (Scribe), `docs/api-changelog.md`, and tests.
- Renaming/removing an API field or endpoint is **breaking**: needs a major version (`config/api.php` → `contract_version`) and `/v2`. CI runs `oasdiff` and fails otherwise.
- Database changes only as migrations. Business tables use `$table->auditColumns()` and the `HasAudit` trait.
- Never commit secrets, `.env`, customer data or the sample feed.

## Code map

- Filter rules live in one place: `app/Feed/ProductQuery.php` (API, admin feed browser and portal product browser all use it).
- Field visibility is a whitelist: `app/Feed/FieldSet.php`. Never build a response from raw feed rows.
- Every admin list uses `App\Filament\Support\Standard` for filters, export (follows filters), import, trash and bulk actions.
- Filament evaluates closures **by parameter name**: use `$query`, `$data`, `$record`, `$state` — not `$q` / `$d`.
