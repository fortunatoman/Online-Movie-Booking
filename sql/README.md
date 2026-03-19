# SQL Notes

The seed/import file is `moviebook.sql` at the project root:

- `online-movie-booking/moviebook.sql`

`docker-compose.yml` mounts it into the MySQL container at:

- `/docker-entrypoint-initdb.d/moviebook.sql`

So database tables are created and populated automatically on first startup.
