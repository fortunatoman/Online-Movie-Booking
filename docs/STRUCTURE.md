# Structure Notes

This project was originally a flat PHP app (many `*.php` files in the root).
To improve clarity without breaking the existing relative `include("...")` and
`href="css/..."` references, I added a small “app” area and some docs folders.

Recommended logical grouping (current on disk):

- `app/db/`: shared database connection helpers (mysqli + PDO, driven by env vars)
- root `*.php`: public entry pages kept in-place
- `admin/`: admin pages + admin templates
- `css/`, `js/`, `img/`, `image/`, `fonts/`: static assets (kept in-place)
- `moviebook.sql`: SQL seed/import used by Docker on first run

If you want the next “perfect” cleanup (true physical re-layout), the usual target
is:

- `public/` for the web root
- `public/assets/` for css/js/img
- `app/` for code (db, helpers, etc.)

But that requires updating many relative links and adjusting the Apache document root.
