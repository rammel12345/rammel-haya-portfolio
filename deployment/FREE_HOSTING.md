# Free classroom deployment · Render and Neon

This is a deployment candidate. The app has not been published. Use a dedicated empty Neon Free project and a Render Free service. Do not enable a paid option. Confirm publication of the profile, screenshots and public CV first.

1. Create the database at [Neon](https://console.neon.tech). Prefer a region close to Singapore. Copy the direct PostgreSQL connection string from Connect privately. Keep SSL enabled. Do not send the connection string in chat or commit it.
2. With the deployment files pushed to the private GitHub repository, connect only that repository to [Render](https://dashboard.render.com). Choose New → Blueprint and review render.yaml. Check that the single web service is Free and that no paid database or disk is included. Stop if payment is requested.
3. Supply the following secret variables directly in Render. Keep the original APP_KEY in a password manager for future deploys.
    - APP_KEY — generate a new deployment-only key privately with `php artisan key:generate --show`. Do not reuse the local key.
    - DB_URL — the Neon connection URI, including sslmode=require. Use a URL-encoded password.
    - INITIAL_OWNER_EMAIL — the owner login email.
    - INITIAL_OWNER_HASH — bcrypt hash of a unique hosted password. In a private terminal in the application, run `php deployment/owner-hash.php`. Copy only the generated hash, including its dollar signs. Keep this value private.
4. Start the deployment. The container uses Render's external URL, applies migrations and provisions five seeded projects and one owner only on an empty database. No local SQLite file, account or inbox is uploaded. Existing owners and projects are preserved. Remove both INITIAL_OWNER variables after successful initialization. Keep APP_KEY and DB_URL.
5. Check /up, /, /login and the guest redirect from /admin/projects. Sign in, create an example with a small image, refresh publicly and restart the service. Verify the image and project survive. Edit and delete the test record, check draft privacy, send a sample message and verify inbox read status. Add the verified live URL to the README.
6. Back up PostgreSQL before migrations. Project uploads use a separate PostgreSQL table with base64 image data, which adds about one third to the file size. Keep uploads small and monitor usage. The local SQLite setup still uses private disk storage. The original covers ship with the image. Outbound mail is disabled here, so password recovery via email requires additional setup.

[Render Free](https://render.com/docs/free) sleeps after 15 minutes of inactivity, can take about a minute to wake, and loses local changes on restart. Visit the site before a demonstration. [Neon Free](https://neon.com/pricing) has usage and storage limits. Neither free tier guarantees uninterrupted availability. Automatic deployments are off. Review and deploy future changes manually.
