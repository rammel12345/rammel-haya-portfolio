# Rammel Haya · Personal Developer Portfolio & Admin Dashboard

Portfolio owner · [Rammel Haya (@rammel12345)](https://github.com/rammel12345)

**IT 110 · Web Systems and Technologies · Caraga State University · Version 1.0**

A public developer portfolio and a private, single-owner workspace in one Laravel application. The hosted portfolio reads projects from Neon PostgreSQL. Local development uses SQLite. The owner can search, filter, create, edit, publish, unpublish and delete projects through the starter sidebar. Contact submissions go to a private inbox.

[Portfolio](http://localhost:8000) · [Sign in](http://localhost:8000/login) · [Recording guide](documentation/VIDEO_DEMONSTRATION_GUIDE.md) · [Requirements](documentation/REQUIREMENTS_TRACEABILITY.md) · [Test report](reports/TEST_REPORT.md)

## Public portfolio

![Public portfolio with Rammel Haya's profile and selected work](evidence/public-1440.png)

[Mobile](evidence/public-390.png) · [Tablet](evidence/public-768.png) · [Dark theme](evidence/public-dark.png) · [Full page](evidence/portfolio-full.png)

## Owner workspace

![Starter sidebar and project and inbox counts](evidence/dashboard-1440.png)

[Manage Projects](evidence/manage-1440.png) · [Mobile management](evidence/manage-390.png) · [FormKit](evidence/project-form.png) · [Missing title](evidence/validation-390.png) · [Inbox](evidence/inbox.png)

Screenshots use a disposable account and example message. Application data and passwords are excluded from the repository.

## Run the prepared Windows workspace

Open PowerShell in `application`. Database, key, dependencies and compiled assets are already present in this workspace. Open [localhost:8000](http://localhost:8000) if the server is running. The prepared workspace already has an owner. Skip owner creation there. When the server is stopped, use the second command.

```powershell
php artisan owner:create
php artisan serve --host=127.0.0.1 --port=8000
```

Enter your own email, then a unique password twice at the hidden prompts. Use 12–72 characters with uppercase and lowercase letters, a digit and a symbol. The command refuses a second owner. There is no default password, public registration or seeded user. Sign in at /login. The lower sidebar account menu includes Sign Out. Use Account Settings to manage the account, security and appearance. Keep the actual owner credentials private.

The supplied Windows machine has system Node 25, which Vite Plus excludes. In this workspace, activate the locally installed Node 26 for a PowerShell session before using npm. The local Composer tool is also available. These sibling tools are deliberately excluded from the ZIP.

```powershell
$env:Path = "$(Resolve-Path ../.tools/node/node_modules/node-win-x64/bin);$env:Path"
node --version
php ../.tools/composer.phar --version
```

## Fresh clone or extracted ZIP

Use PHP 8.3+ with Laravel's [required extensions](https://laravel.com/docs/13.x/deployment), PDO SQLite, SQLite3, Fileinfo and GD for image tests. Provide a writable PHP temp directory, Composer 2, Git and npm with Node 22.18+, 24.11+ on those respective major lines, or 26+. Prefer a short, private, local path. PowerShell 7 examples follow. Run these once in a **new** checkout.

```powershell
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan owner:create
npm.cmd ci
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
```

When Windows reports that bootstrap/cache must be writable even though you can create files, use `./tools/Install-PHP.ps1` in place of composer install. It uses a temporary cache on the same drive during installation. With the original local tools available, use `./tools/Install-PHP.ps1 -ComposerPhar ../.tools/composer.phar`. On macOS or Linux use cp, touch and npm in place of the Windows equivalents.

Keep `DB_CONNECTION=sqlite`, leave DB_DATABASE unset for the local default and set APP_URL to the actual origin. The example disables debug pages and encrypts sessions. Never regenerate an existing application key as a routine launch step. The initial seed adds five project summaries. Future schema updates use `php artisan migrate`. Repeating the seed can restore deleted examples. The private local disk holds uploaded images without a public symlink. SQLite, uploaded content, logs, credentials and dependencies stay outside Git.

## Development and verification

For live changes, run `npm.cmd run dev` in a second terminal alongside Artisan. Stop Vite before checking the production build. Build with `npm.cmd run build` and serve the application through PHP. Run the following inside the repository with the development dependencies installed.

```powershell
php artisan test
php vendor/bin/pint --test
php vendor/bin/phpstan analyse --memory-limit=768M
npm.cmd run check
npm.cmd run types:check
npm.cmd run build
node tests/Browser/verify.mjs
```

PHPUnit uses in-memory SQLite. Browser QA needs Microsoft Edge, a free port 8179, working PHP upload temp storage and the compiled assets. It regenerates evidence using a disposable file database. The test controls only its own server. Do not run with production configuration cached.

**Verified locally.** All 51 tests passed with 345 assertions. Edge checks covered 390, 768 and 1440 px. The suite verified a missing title, owner sign-in, create with an upload, a server restart, public refresh after edits and deletion, contact submission, marking a message read, guest redirect and signed-in non-owner denial. No unexpected page or console errors occurred. See the [browser log](reports/browser-results.txt).

## Implementation and submission

- Laravel 13, Fortify, Eloquent, Laravel Form Requests, SQLite, Vue 3, Inertia 3, FormKit, Tailwind CSS 4, TypeScript, Lucide and local Inter fonts. [Architecture and source provenance](documentation/PROJECT_BLUEPRINT.md) · [Schema](documentation/DATABASE_SCHEMA.md) · [Design](documentation/DESIGN_SYSTEM.md).
- Main contains the complete implementation. The preserved `demo/add-project-start` branch at `a868a5c` supports genuine live implementation. Use the original repository or separate Git bundle for branches. See the [two-part video guide](documentation/VIDEO_DEMONSTRATION_GUIDE.md).
- [Private GitHub repository](https://github.com/rammel12345/rammel-haya-portfolio). [Live portfolio](https://rammel-haya-portfolio.onrender.com) · [Owner login](https://rammel-haya-portfolio.onrender.com/login). Render Free may take a minute to wake after inactivity. [Production instructions](documentation/DEPLOYMENT_GUIDE.md) cover persistent storage, account setup and live verification. The instructor needs access to the repository and recorded video.
- The supplied CV informs the project descriptions, awards and experience. The [public CV](public/Rammel-Haya-CV.pdf) omits personal email and phone. Project screenshots remain labeled placeholders where unavailable. Local account email uses the log mailer. Recovery and verification by email in production require SMTP.
- [Final validation](reports/FINAL_VALIDATION_REPORT.md) · [Technical handoff](documentation/TECHNICAL_HANDOFF.md) · [Progress](reports/PROGRESS.md).
