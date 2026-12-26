# Technical handoff · version 1.0

**Rammel Haya — Personal Developer Portfolio & Admin Dashboard**

The working repository is the `application` folder inside FINAL PROJECT. The original HTML portfolio and instructor PDF are preserved alongside it. The source ZIP is for review or fresh installation. Local dependencies, installed tooling, runtime files, keys, user records and databases are excluded. The separate Git bundle carries both branches.

## First session on the prepared machine

1. Open [the portfolio](http://localhost:8000). If the server is no longer running, open PowerShell in application and run `php artisan serve --host=127.0.0.1 --port=8000`.
2. On a new installation only, run `php artisan owner:create` once. Supply your email and a unique, confirmed password with at least 12 characters, mixed case, a digit and a symbol. Credentials stay on the machine. Do not show these prompts in the recording.
3. [Sign in](http://localhost:8000/login) and use Dashboard Overview, Manage Projects and Inbox. The user menu at the foot of the sidebar contains Sign Out. Registration is off. For future starts only the server is needed. The local preview runs on loopback only. Stop a foreground server with Ctrl+C. If a hidden preview is running, identify the listener on port 8000 and verify its process and command before stopping it.

A fresh installation starts with six applied migrations, five published projects, no user records and no messages. Browser QA used a separate database. New projects default to published. Drafts and private image uploads require owner access. Contact messages are stored directly. No email service is required for the inbox.

## Toolchain used

| Layer             | Versions                                                                                                                      |
| ----------------- | ----------------------------------------------------------------------------------------------------------------------------- |
| Backend           | PHP 8.3.26, Composer 2.11.4, Laravel 13.49.0, Fortify 1.45.0, inertia-laravel 3.8.0                                           |
| Frontend          | Node 26.15.1, npm 11.6.2, Vue 3.5.48, Inertia Vue 3.12.0, FormKit 2.10.0, TypeScript 5.9.3, Tailwind 4.3.5, Lucide Vue 1.96.0 |
| Storage and tools | SQLite 3.40.0 via PHP, Git 2.51.0, Playwright 1.66.1 and Edge 159.0.4402.78                                                   |

The [README](../README.md) contains clean installation, local tool selection, build and test commands. The Windows helper handles the synced-folder PHP cache probe. Keep the database and private storage on a single machine. Protect the synced folder because it may hold personal messages after use.

## Branches and distribution

| Artifact                              | Purpose                                                                                                                           |
| ------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| `main` / tag `v1.0`                   | Completed application, instructions, tests, screenshots and validation                                                            |
| `demo/add-project-start` at `a868a5c` | Runnable pre-create starting point with the list and dashboard. Both the build and listing tests passed before the branch was cut |
| `Rammel-Haya-IT110-v1.0.zip`          | Sanitized source snapshot. Extract and follow the fresh setup instructions                                                        |
| `Rammel-Haya-IT110-v1.0.bundle`       | Portable Git history and original recording checkpoint                                                                            |

To restore history elsewhere, run these commands next to the bundle. Choose an unused destination.

```powershell
git clone -b main ./Rammel-Haya-IT110-v1.0.bundle portfolio-restored
Set-Location portfolio-restored
git branch demo/add-project-start origin/demo/add-project-start
git branch -v
```

For recording, use [the two-part guide](VIDEO_DEMONSTRATION_GUIDE.md) from the restored repository or the original local Git repository. Do not modify the preserved branch. The guide explains how to record in a separate clone so main remains ready for the walkthrough.

## Verification and delivery

[51 PHP tests, 345 assertions and browser checks](../reports/TEST_REPORT.md) passed. [Screenshots](../evidence), [rubric matrix](REQUIREMENTS_TRACEABILITY.md), [final validation](../reports/FINAL_VALIDATION_REPORT.md) and [production guide](DEPLOYMENT_GUIDE.md) detail the evidence and remaining work.

Use the [private repository](https://github.com/rammel12345/rammel-haya-portfolio) for submission. [Invite the instructor](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/repository-access-and-collaboration/inviting-collaborators-to-a-personal-repository) and confirm access. Record both video parts, check playback and submit both links. Hosting is an optional bonus. The portfolio is deployed at https://rammel-haya-portfolio.onrender.com. The owner reports completing the recording. Video playback, sharing permissions, instructor repository access and final submission remain to be confirmed.
