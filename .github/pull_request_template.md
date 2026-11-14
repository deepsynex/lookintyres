## What and why

<!-- Ticket: #123 -->

## Screenshots (UI changes)

## Checklist

- [ ] PR title is a Conventional Commit (`feat(api): …`, `fix(portal): …`) — it becomes the squash commit
- [ ] **API change?** If yes: scope is `(api)`, `docs/api-changelog.md` updated, Scribe docblocks updated
- [ ] **Breaking API change?** If yes: `!` in the title and `config/api.php` contract version bumped to a new major (`/v2`)
- [ ] **Migration?** If yes: noted here; it is reversible or safe to run with `migrate --force`
- [ ] Tests added / updated (`vendor/bin/pest`)
- [ ] No secrets, customer data or sample feed files committed
