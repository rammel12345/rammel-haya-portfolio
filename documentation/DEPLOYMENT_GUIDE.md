# Production deployment

**Prepared, awaiting a destination and authorization.** There is no hosted URL. Publishing would expose the supplied public profile and photo. Confirm consent, budget, repository visibility and account access first.

## Hosting decision

| Option                                                                          | Data and release considerations                                                                                                                                                       |
| ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Single Linux VPS with a persistent local disk (recommended for the course demo) | PHP-FPM, Nginx, TLS and persistent paths outside the release folder. SQLite suits a single application host with light write traffic. The owner manages patches and backups.          |
| [Render paid web service with a disk](https://render.com/docs/disks)            | Mount persistent storage and put both SQLite and private images below the mount. Run migrations at runtime with the disk available. The build filesystem is unsuitable for live data. |

Do not deploy SQLite on multiple replicas or use a temporary filesystem for uploads. A future multi-instance service would need a managed database and shared private file storage. That topology is outside this single-host release.

## Single-host release checklist

1. Provision a supported, patched PHP 8.3+ runtime with the extensions in the README, Composer 2 and compatible Node. Set the PHP upload limit at least 2 MB, post and web server body limits above 2 MB, and enable a writable private PHP upload temp directory. Restrict access to the service and deployment users. Use a non-root release account.
2. Check out main into a fresh release directory. Use a persistent directory at `/srv/portfolio/shared` owned by the service account, with directory permissions 0750 or stricter. Create `private/` and an empty `database.sqlite` **only on first use**. The SQLite directory must permit journal writes. Restrict the database and secret file to their owner (0600). Grant PHP write access to `storage` and `bootstrap/cache`. Never make the whole release world-writable.
3. Use [the production template](../deployment/production.env.example) for the protected environment. Replace the example origin with the final HTTPS URL. The kit uses this origin for passkeys. Configure real SMTP for recovery and email changes. The public contact form stores submissions locally and needs no email. Keep the same secret APP_KEY across releases. Use a secure secret store and do not log or commit it.
4. Run the commands below in the release directory with the production environment loaded. Generate the key only when initializing a new protected .env. For an external secret manager, enter the provisioned key there. Use a build worker when the web host has no Node.

```sh
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
# First installation with a new .env only
php artisan key:generate --force
npm ci
npm run build
php artisan migrate --force
# First installation only
php artisan db:seed --force
php artisan owner:create
php artisan optimize
```

5. Point the domain at the host and configure HTTPS, HTTP to HTTPS redirects and PHP-FPM with the [Laravel Nginx example](https://laravel.com/docs/13.x/deployment). Set the document root to the release's `public/` and allow only the front controller as executable PHP. Do not expose private storage through a public link. Activate the release and reload PHP-FPM. Use `/up` as a liveness check.
6. Open a guest window and verify the profile, photo, project cards, draft protection and login redirect. Sign in as owner, add an image project, refresh publicly, edit and refresh, restart the service, verify both photo and record, delete and refresh. Submit a test message and mark it read. Check the browser console and secure cookies. Add the verified URL and results to the README and reports.
7. Back up the SQLite file using a consistent SQLite backup plus the corresponding private files and encrypted key backup. Test restoration away from production. Before a migration, retain the previous release and snapshot. For rollback, use the prior compatible release or restore the matching snapshot during maintenance. Avoid resetting production data or repeating the starter seeder after deliberate deletions.

No account, paid service, remote repository or public distribution was created during preparation.
