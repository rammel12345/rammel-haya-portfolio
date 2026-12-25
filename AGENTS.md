# IT 110 development agreement

Read reports/PROGRESS.md first. The three-page instructor guide in the parent workspace governs acceptance. Keep the adjacent static site and guide unchanged. Never commit private files or invent experience, links, imagery or credentials.

- Maintain a single Laravel application with Fortify, Inertia, Vue 3, TypeScript, Tailwind, the kit sidebar and right content panel. Use typed props, reusable components, thin controllers, Eloquent, migrations, factories and isolated tests.
- Public pages show verified profile, skills and latest published projects. Check layouts at 390, 768 and 1440 px, both themes, keyboard access and reduced motion.
- Keep registration off. Require authentication and the owner gate before management, then policies and Form Requests for writes. Keep the owner flag out of mass assignment. Retain CSRF, throttling, private uploads, safe links and escaped output. Never commit .env, databases, keys, real messages, generated credentials or uploaded files.
- Use FormKit on both project forms. Verify missing title fails without a write. Verify create, edit and delete survive a public refresh. Check guests redirect, non-owners get 403, and private inbox read status persists.
- Run php artisan test, vendor/bin/pint --test, vendor/bin/phpstan analyse, npm run check, npm run types:check and npm run build. Keep screenshots and the traceability report current. Use a disposable database for browser checks.
- Preserve demo/add-project-start permanently at the working pre-create checkpoint. Record real implementation on a new branch. Keep main complete. Do not push, publish, buy hosting or share credentials without explicit authorization.
