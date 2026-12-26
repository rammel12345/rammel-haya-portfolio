# Rammel Haya · Personal Developer Portfolio & Admin Dashboard

**IT 110 · Web Systems and Technologies · Caraga State University**

A public developer portfolio and a private owner dashboard built with Laravel, Vue and Inertia. Visitors can explore published projects, download the public CV and send messages. The owner can manage projects and read contact submissions through the dashboard.

**[Live portfolio](https://rammel-haya-portfolio.onrender.com) · [Owner sign-in](https://rammel-haya-portfolio.onrender.com/login) · [GitHub profile](https://github.com/rammel12345)**

## Contents

- [Features](#features)
- [Technology and architecture](#technology-and-architecture)
- [Screenshots](#screenshots)
- [Local installation](#local-installation)
- [Owner account](#owner-account)
- [Development commands](#development-commands)
- [Configuration and storage](#configuration-and-storage)
- [Validation and access control](#validation-and-access-control)
- [Testing and verification](#testing-and-verification)
- [Deployment](#deployment)
- [Project structure](#project-structure)
- [Recording and submission](#recording-and-submission)
- [Troubleshooting](#troubleshooting)
- [Supporting documentation](#supporting-documentation)

## Features

### Public portfolio

- Profile, education, experience, recognition and technical skills based on the owner's supplied information.
- Color portrait, locally hosted Inter fonts and downloadable public CV.
- Published projects loaded from the database with individual detail pages.
- Selected-project carousel with arrow buttons, project selectors, keyboard navigation, mouse dragging and touch-swipe handlers.
- Responsive layouts, mobile navigation and persistent light/dark appearance.
- Contact form connected to the owner's private inbox.

The featured work includes STREAM and Disaster Connect, alongside the original personal portfolio. Academic concept entries are identified as concepts. The owner controls publication, so the public project count can differ from the initial seed.

### Owner workspace

- Authenticated dashboard with project and unread-message counts.
- Project creation, viewing, editing and deletion.
- Search, category filtering and deletion confirmation.
- FormKit forms with Laravel validation feedback.
- Title, description, category, technologies, project URL and GitHub URL.
- Cover image upload, replacement and removal.
- Featured and published/draft controls.
- Private inbox with message details, read status and unread counts.
- Account settings through the Laravel starter authentication interface.

## Technology and architecture

| Layer | Implementation |
| --- | --- |
| Server | PHP 8.3+, Laravel 13 and Eloquent |
| Authentication | Laravel Fortify, owner gates/middleware and model policies |
| Validation | Laravel Form Requests |
| Frontend | Vue 3, TypeScript and Inertia 3 |
| Forms | FormKit and Inertia form submission |
| Styling | Tailwind CSS 4, custom portfolio CSS and Lucide icons |
| Build | Vite Plus and Laravel Wayfinder |
| Local database | SQLite |
| Hosted database | Neon PostgreSQL |
| Hosting | Render Free Docker web service |
| Verification | PHPUnit, PHPStan/Larastan, Pint, Vue type checks and Playwright |

Dependency constraints are recorded in [composer.json](composer.json) and [package.json](package.json). The lockfiles identify resolved dependencies.

Laravel routes receive requests and controllers load data through Eloquent. Inertia passes that data to Vue pages. Project submissions pass authentication, authorization and validation before the controller saves the accepted fields. A successful save returns to management with updated records. Public pages display published projects.

The project extends the official Laravel Vue starter kit with the portfolio, project management and inbox features. Source provenance is described in [the project blueprint](documentation/PROJECT_BLUEPRINT.md).

## Screenshots

These earlier local verification captures document the tested workflow. They precede the current color portrait and selected-project carousel. Visit the live portfolio for the current public design.

![Earlier desktop portfolio verification capture](evidence/public-1440.png)

![Owner dashboard using demonstration data](evidence/dashboard-1440.png)

[Mobile](evidence/public-390.png) · [Tablet](evidence/public-768.png) · [Dark appearance](evidence/public-dark.png) · [Manage projects](evidence/manage-1440.png) · [Mobile management](evidence/manage-390.png) · [Project form](evidence/project-form.png) · [Validation](evidence/validation-390.png) · [Inbox](evidence/inbox.png)

Evidence uses demonstration accounts and messages. Private databases and credentials are excluded from source control.

## Local installation

### Prerequisites

- PHP 8.3+ with the extensions required by the installed Laravel dependencies.
- PDO SQLite and SQLite3 for local development, plus Fileinfo and GD for image validation/tests.
- Composer 2, Git and npm.
- A supported Node version for the locked tools. Use Node 24.11+ on the 24 line or Node 26+. The prepared workspace uses Node 26. System Node 25 produced unsupported-engine warnings during setup.
- Writable PHP temporary storage and application storage/cache directories.

### Fresh checkout using PowerShell

The repository is private. Clone it with an account that has access.

~~~powershell
git clone https://github.com/rammel12345/rammel-haya-portfolio.git
Set-Location rammel-haya-portfolio
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan owner:create
npm.cmd ci
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
~~~

Open **http://localhost:8000** and sign in at **http://localhost:8000/login**.

### Fresh checkout using Git Bash, Linux or macOS

~~~bash
git clone https://github.com/rammel12345/rammel-haya-portfolio.git
cd rammel-haya-portfolio
cp .env.example .env
touch database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan owner:create
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
~~~

These commands assume a fresh checkout. Set APP_URL to the local server's actual origin. The example environment uses SQLite, encrypted database sessions and disabled debug pages. The initial seed creates five project summaries. Repeating the seed can restore deleted seeded examples.

### Existing prepared workspace

From an already configured application directory, start the server.

~~~bash
php artisan serve --host=127.0.0.1 --port=8000
~~~

Retain the existing environment, database and application key. Generate a key during first setup and preserve it for later launches. Apply later schema changes with php artisan migrate.

## Owner account

On a fresh local installation, run the following after migrations.

~~~bash
php artisan owner:create
~~~

Enter the owner's email and a password at the interactive prompts. Passwords use hidden entry and require 12–72 characters, uppercase and lowercase letters, a number and a symbol. The command refuses a second owner.

Public registration is disabled. Credentials are managed privately. After signing in, use Dashboard Overview, Manage Projects, Inbox or Account Settings. The sidebar account menu includes Sign Out.

Hosted first-time provisioning uses secret initialization variables and preserves an existing owner.

## Development commands

Run the PHP server and frontend development server in separate terminals.

~~~bash
php artisan serve --host=127.0.0.1 --port=8000
~~~

~~~bash
npm run dev
~~~

To inspect a production-style build, stop the frontend development server and run npm run build. Keep the PHP server running.

### Prepared Windows tools

The original workspace includes a sibling .tools folder outside this repository and source archive. The commands below apply when that folder exists. Fresh clones can use normally installed compatible Node and Composer.

PowerShell build command from the application directory

~~~powershell
& ../.tools/node/node_modules/node-win-x64/bin/node.exe ./node_modules/vite-plus/bin/vp build
~~~

Git Bash equivalent

~~~bash
../.tools/node/node_modules/node-win-x64/bin/node.exe ./node_modules/vite-plus/bin/vp build
~~~

## Configuration and storage

| Variable | Purpose |
| --- | --- |
| APP_URL | Local application's actual origin. Hosted startup uses Render's external URL. |
| APP_KEY | Permanent encryption key, generated privately during first setup. |
| APP_DEBUG | Disabled in the example and production configuration. |
| DB_CONNECTION | sqlite locally and pgsql on the configured host. |
| DB_URL | Secret hosted PostgreSQL connection URI. |
| DATABASE_IMAGES | Enables database-backed uploaded images for hosting. |
| SESSION_DRIVER | Database-backed sessions. |
| SESSION_COOKIE | Use distinct names for separate local practice copies. |
| SESSION_SECURE_COOKIE | Enabled for the HTTPS deployment. |
| MAIL_MAILER | Local example logs mail. Hosted configuration uses the array mailer. |
| INITIAL_OWNER_EMAIL / INITIAL_OWNER_HASH | Private first-time hosted owner provisioning values. |

Local SQLite installations store uploaded images in private application storage and serve them through application routes. Hosted database-image mode stores uploaded image data in PostgreSQL. Base64 encoding adds storage overhead. Bundled screenshots and the portrait ship with the application.

Contact submissions are stored in the inbox database. Email delivery requires a configured mail provider. Configure and verify outbound mail before relying on email recovery or verification messages.

Preserve the production application key and keep private database backups. Environment files, connection strings, credentials, private databases, uploaded content, logs and generated dependencies stay outside Git. The public CV omits the supplied personal phone and email.

## Validation and access control

| Field or action | Rule |
| --- | --- |
| Title | Required string, maximum 120 characters |
| Category | Required string, maximum 60 characters |
| Description | Required string, maximum 5,000 characters |
| Project/GitHub links | Optional HTTP(S) URLs, maximum 2,048 characters, embedded credentials rejected |
| Technologies | Up to 16 distinct strings, maximum 40 characters each |
| Image | JPEG, PNG or WebP, maximum 2 MiB and 4,096 × 4,096 pixels |
| Featured/published state | Boolean values validated by the request |
| Management | Signed-in, verified owner required |
| Public project access | Published content visible to visitors, with policy controls for drafts |

FormKit gives browser feedback. Laravel Form Requests enforce server validation and model policies enforce permissions. CSRF protection, contact throttling and explicit validated-field handling are covered by the application and feature tests.

## Testing and verification

Run checks from the repository root with development dependencies installed.

~~~bash
php artisan test
php vendor/bin/pint --test
php vendor/bin/phpstan analyse --memory-limit=768M
npm run check
npm run types:check
npm run build
node tests/Browser/verify.mjs
~~~

Use npm.cmd on PowerShell if execution policy blocks the npm PowerShell shim.

PHPUnit uses in-memory SQLite. The browser runner needs Microsoft Edge, free port 8179, built assets and writable PHP upload temporary storage. It uses disposable data and isolated image storage and controls its own test server. Run it with local configuration.

### Verification scope

- The original checked-in automated report records 51 passing tests and 345 assertions, PHPStan level 7 with zero errors, passing formatting/type checks and a successful production build. These figures describe that recorded run.
- Local browser checks covered 390, 768 and 1,440 pixel widths, sign-in, validation, uploads, CRUD, public refreshes, contact submission and inbox read status.
- A local uploaded image and project survived a local server restart.
- The owner confirmed hosted sign-in, CRUD and image upload. A hosted inbox screenshot showed a received message and read status.
- The latest mobile update built successfully. The live page had no horizontal overflow at 390 pixels, the portrait was centered and arrow navigation changed the selected project.
- The owner reports completing both video recording parts.

Physical-phone swipe behavior and hosted uploaded-image persistence across a service restart remain unconfirmed. Video playback and sharing access require confirmation. Earlier test and audit results describe their original runs.

See [the test report](reports/TEST_REPORT.md), [browser results](reports/browser-results.txt) and [PHPUnit report](reports/phpunit.json).

## Deployment

The live application uses a Render Free Docker web service and Neon PostgreSQL. Configuration is tracked in [render.yaml](render.yaml), [Dockerfile](Dockerfile), [.dockerignore](.dockerignore) and [deployment/start.sh](deployment/start.sh).

The service is configured for Singapore, a health check at /up and manual deployments. An idle free instance can take time to wake. Visit the portfolio before demonstrating it.

### Initial deployment to a new environment

1. Create an empty PostgreSQL database and obtain its SSL connection URI privately.
2. Connect the repository to a Render Blueprint and review the configured Free web service.
3. Supply a deployment-specific APP_KEY, private DB_URL, INITIAL_OWNER_EMAIL and INITIAL_OWNER_HASH through secret environment settings.
4. Generate the bcrypt hash privately with php deployment/owner-hash.php. Preserve the complete hash when entering it.
5. Deploy. Startup applies migrations and initializes the owner and seed projects on an empty database. Initialization preserves existing owner and project data.
6. Verify /up, public pages, login, guest redirects, CRUD, uploads and inbox behavior. Check persistence across a restart.
7. Remove the initial owner provisioning variables after successful initialization. Retain APP_KEY and database configuration.

### Deploying updates

1. Review changes and run appropriate checks.
2. Commit and push the intended changes to main.
3. In Render, select **Manual Deploy → Deploy latest commit**.
4. Wait for a successful deployment and verify the changed public pages.

Back up the database before schema changes and preserve the same production encryption key. Supporting procedures are in [the hosting guide](deployment/FREE_HOSTING.md) and [deployment documentation](documentation/DEPLOYMENT_GUIDE.md). Some supporting documents describe earlier project stages. Refer to this README and the hosted verification notes for current completion status.

## Project structure

~~~text
app/
  Console/Commands/       Owner setup and hosted initialization
  Http/Controllers/       Public, project and inbox requests
  Http/Requests/          Validation and authorization
  Models/                 Database models
  Policies/               Model access rules
bootstrap/                Laravel bootstrap
config/                   Application configuration
database/                 Migrations, factories and seeds
deployment/               Container startup and hosting guidance
documentation/            Architecture, rubric and handoff guides
evidence/                 Earlier verification screenshots
public/                   Public assets, CV and entry point
reports/                  Test results and progress
resources/
  css/                    Application and portfolio styling
  js/components/          Shared UI, forms and project carousel
  js/pages/               Public and owner pages
routes/                   Web and settings routes
tests/                    PHP tests and browser runner
tools/                    Windows installation helper
~~~

## Recording and submission

The owner reports completing the coding demonstration and finished-application walkthrough. The video link has not been added to this repository.

The preserved demo/add-project-start branch points to **06d6914** and provides a working project list before Add Project is implemented. The completed application is on main. Older guides may reference the earlier identifier from before the Git author-history update.

To prepare a separate recording checkout from an existing repository

~~~bash
git clone --no-hardlinks --branch demo/add-project-start . ../recording
cd ../recording
git switch -c recording/add-project
~~~

Follow local setup using a separate environment, key and database. Use a distinct port and session-cookie name. Install that checkout's dependencies and build its frontend. Preserve the demo branch as the starting checkpoint.

The recording demonstrates implementing Add Project, followed by a walkthrough of the public portfolio, protected dashboard, CRUD, validation, uploads and inbox. See [the recording guide](documentation/VIDEO_DEMONSTRATION_GUIDE.md).

Submit the live portfolio, repository and video links, plus a source archive if requested. Grant instructor access to this private repository and confirm video playback and viewing permission before submission.

## Troubleshooting

| Symptom | Action |
| --- | --- |
| Git Bash reports unexpected token & | Use the Git Bash command above. The leading ampersand is PowerShell syntax. |
| Unsupported Node engine warning | Check node --version and select a compatible Node release. |
| Missing application key | On first setup, copy the environment example and generate the key before building. |
| Vite manifest missing | Install frontend dependencies, run the production build and refresh. |
| Windows bootstrap/cache permission error | Use ./tools/Install-PHP.ps1 instead of composer install. With prepared tools, pass -ComposerPhar ../.tools/composer.phar. |
| PHP temporary-file/upload error | Verify the PHP temporary directory exists and is writable. |
| Practice form returns 403 | Check ProjectPolicy::create(), owner status and the Form Request authorize method. |
| A project is absent publicly | Check its published state in management. |
| Recovery email does not arrive | Configure an outbound provider. The hosted array mailer does not send mail. |
| Hosted site is slow after inactivity | Allow the free instance to wake and retry. |
| Practice copies interfere with sign-in | Give copies distinct session-cookie names and databases. Use separate browser profiles when needed. |

## Supporting documentation

| Document | Purpose |
| --- | --- |
| [Requirements traceability](documentation/REQUIREMENTS_TRACEABILITY.md) | Instructor requirements mapped to implementation and evidence |
| [Project blueprint](documentation/PROJECT_BLUEPRINT.md) | Architecture and source provenance |
| [Database schema](documentation/DATABASE_SCHEMA.md) | Data model |
| [Design system](documentation/DESIGN_SYSTEM.md) | Original interface decisions |
| [Test report](reports/TEST_REPORT.md) | Automated, browser and hosted verification |
| [Technical handoff](documentation/TECHNICAL_HANDOFF.md) | Operational and delivery guidance |
| [Progress log](reports/PROGRESS.md) | Milestones and pending checks |

The application targets a single owner and a small portfolio. Hosted email delivery requires additional configuration. Browser evidence primarily covers local Edge. Recent mobile changes have narrower verification than the original full browser run. Historical screenshots and reports can show earlier layouts. Final video playback, instructor access and submission receipt have not been independently reviewed.
