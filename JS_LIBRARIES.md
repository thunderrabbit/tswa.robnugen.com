# JavaScript libraries

The site loads no third-party JavaScript. There is no CDN script, no
import map, no `import` statement, no npm package and no build step. Every
script is the site's own.

## Third-party libraries

None.

## Scripts the site loads from a file

### wwwroot/js/send-as-hex.js

- **What**: the site's own script. On submit it sends each password field
  as the hex of its UTF-8 bytes under `<name>_hex`, so the host's firewall
  does not refuse the request. Read on the PHP side by `Input\PasswordField`.
- **Version**: none; it is versioned with the site, and its URL carries
  `\Version\Site::SEMVER` (bump it when the file changes).
- **How**: a copy in the repo (`wwwroot/js/`). Not a library.
- **Needs**: nothing (uses `TextEncoder` and `FormDataEvent` from the browser).
- **Loaded at**:
  - `templates/login/index.tpl.php:44`: `src="/js/<?= \Version\Site::SEMVER ?>/send-as-hex.js"`
  - `templates/login/register.tpl.php:57`: `src="/js/<?= \Version\Site::SEMVER ?>/send-as-hex.js"`
  - `templates/profile/index.tpl.php:59`: `src="/js/<?= \Version\Site::SEMVER ?>/send-as-hex.js"`
- **Latest**: not applicable.

## Inline scripts (the site's own)

- `templates/admin/migrate_tables.tpl.php:2`: `applyMigration()`, a
  `fetch()` POST to `/admin/apply_migration.php` with the CSRF token.
- `templates/welcome.tpl.php:120`: the demo's verdict tables and page logic,
  in one self-contained function.

## For later steps

- Nothing to upgrade: no library, so no step in this track has a library to
  change.
- `wwwroot/js/.htaccess` strips the version segment from the URL, so a new
  script copies that file (see CLAUDE.md, Cache-busting assets).
