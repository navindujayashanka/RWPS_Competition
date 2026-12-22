# Architecture and Team Ownership

## Folder Map

- `config/`: shared application constants and the tracked database example; local `db.php` stays untracked.
- `database/`: repeatable schema and optional fake demo data.
- `includes/`: shared page layout, navigation, and CSRF helpers.
- `api/`: JSON response/input helpers and request endpoints.
- `assets/`: shared CSS tokens, styles, JavaScript, and images.
- `docs/`: architecture and sprint coordination notes.
- `index.php`: page entry point and local database setup notice.

## Two-Person Sprint Ownership

- **Developer A — UI:** `assets/` and `includes/header.php`, `includes/footer.php`, `includes/nav.php`.
- **Developer B — backend:** `api/`, `config/`, `database/`, and `includes/csrf.php`.
- **Coordinate before editing:** `index.php`, `README.md`, and this document. Agree on request/response fields before changing API behavior.

Keep changes within each boundary where practical. Share interface changes early so integration does not require conflicting edits.
