# app/

Code that is shared by multiple PHP pages lives under `app/`.

- `app/db/` contains the shared database connection helpers.

The original project keeps most public pages in the repository root to avoid breaking
existing `include("header.php")` and relative asset paths.
