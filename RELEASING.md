# Releasing

Two independent versions (PLAN §10):

| | Product version | API contract version |
|---|---|---|
| Where | git tag `vX.Y.Z`, `APP_RELEASE` (footer, `/health`) | `config/api.php` → `contract_version`, `X-API-Version`, `/me` |
| Moves | every release | only when an `(api)` change ships |

## Checklist

1. **Bump the version.** release-please opens a release PR on `main` from the Conventional Commits. If the release has `(api)` changes, also bump `contract_version` in `config/api.php` (minor = additive, major = breaking → new `/vN`).
2. **Update both changelogs.** Review/reword `CHANGELOG.md` in the release PR (add the product → API version row); add the customer entry to `docs/api-changelog.md`.
3. **Regenerate the docs:** `php artisan scribe:generate` (version is stamped from `config/api.php`).
4. **OpenAPI diff:** CI runs `scripts/check-api-breaking.sh`. The release fails if a breaking change has no major bump.
5. **Run the tests:** `vendor/bin/pest` (CI must be green).
6. **Tag and deploy:** merging the release PR tags `vX.Y.Z`; merging to `main` deploys production (`.github/workflows/deploy.yml`). Note in the release whether it includes migrations.
7. **Email customers** if `docs/api-changelog.md` has new entries (deprecations: at announcement, 30 days and 7 days before the sunset).

Rollback: *Actions → Deploy → Run workflow* with the previous tag. Feed problems: *Admin → Feed builds → Roll back*.
