# Database and persistence

SQLite lives at `database/database.sqlite` locally. The file and its journals are ignored. Migrations remain under `database/migrations`. Use `php artisan migrate` for schema upgrades and seed once during initial setup. The database is never reset by startup.

| Table | Columns and constraints |
| --- | --- |
| users | Starter fields including unique email, hash, verification and two-factor fields. The unique nullable boolean is_owner allows regular users with NULL and a single owner with true. Only the CLI assigns the flag. |
| projects | id, title (120), unique slug (180), description (text, max 5000), category (60), optional project_url and github_url (2048), nullable image_path, technologies (JSON list), is_featured (false), is_published (true), created_at and updated_at. Index on publication and update time. |
| messages | id, name (100), email (254), message (text, max 5000), indexed is_read (false), nullable read_at, created_at and updated_at. |
| Starter infrastructure | Password reset tokens, sessions, passkeys, jobs, failed jobs, batches, cache and locks retain the kit migrations. |

All project and inbox records belong to the one portfolio. Authorization is global to the designated owner, with no client-selectable user ID. Project and Message use model factories, attribute allowlists and casts. Slugs are generated once and survive title edits. Ties in saved time use descending id. Technologies permit up to 16 distinct values, each at most 40 characters.

The original portfolio preview uses an internal sentinel, `original`, resolved to the public static screenshot. Uploaded images receive generated private paths. Draft photos are unavailable through a storage symlink. Back up the private disk alongside the database. Keep SQLite on one machine. Close other instances before moving the project or synchronizing database copies.

`DatabaseSeeder` inserts the five supplied summaries by slug and does not seed credentials. Re-running it leaves existing slugs unchanged but restores any deleted seed slugs. Avoid routine seeding after edits. `php artisan owner:create` requires a unique email and a confirmed, hidden password with mixed case, digits and a symbol. Provision only from a trusted terminal.
