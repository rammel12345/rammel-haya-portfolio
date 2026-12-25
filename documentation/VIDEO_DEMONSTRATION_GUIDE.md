# Record two parts in order

Record your own screen and explain your own changes. Confirm that the instructor can open the final video. Keep passwords, .env, private messages, browser account details and unrelated windows off camera. Use a test message and your own demonstration content. No recording is included in this handoff.

## Prepare off camera

Use the original Git repository or a clone from the separate Git bundle. A source ZIP alone has no branches. Keep the completed site on port 8000. Create a separate local clone so the recording can use a separate database. In the application repository, run the following in PowerShell.

```powershell
git branch --list
git clone --no-hardlinks --branch demo/add-project-start . ../recording
Set-Location ../recording
git switch -c recording/add-project
git rev-parse --short HEAD
```

The initial revision is `a868a5c`. Its starter sign-in, dashboard, database, public portfolio, list and filters work. There is no Add action, create policy, StoreProjectRequest or POST route for projects. The branch predates the Windows cache helper and final lock metadata refresh. Install outside synced folders if possible. On a fresh clone, use the README setup with a separate database and change APP_URL to `http://localhost:8001` and SESSION_COOKIE to `recording_session`. Create a demo owner privately and build the assets. Use `php artisan serve --port=8001`. Use a separate browser profile from the completed app. With Vite running, keep a separate terminal for Artisan. Without Vite, rebuild after changes to Vue.

## Part 1 · Implement Add Project

Start with the running list. Show the route file and the missing Add action. Implement the path below while recording. Build a small working form first. Image uploads and editing are already available on main for the full walkthrough.

1. **Route.** In `routes/web.php`, add `Route::post('admin/projects', [ProjectController::class, 'store'])->name('projects.store');` within the existing auth, owner and verified middleware group. Explain that hiding a button cannot protect a POST.
2. **Authorization and validation.** Run `php artisan make:request StoreProjectRequest`. Add a create method to ProjectPolicy that returns true only for an owner. In authorize, check the signed-in user's permission to create Project records. In rules, require title, category and description as strings with maximum lengths 120, 60 and 5000. Validate a supplied project URL as HTTP or HTTPS. Explain that FormKit gives quick feedback while Laravel enforces each rule independently.
3. **Store.** Import StoreProjectRequest. Type-hint it in ProjectController::store. Use the validated fields and explicitly provide an empty technologies array when it is absent. The database requires the array. The model creates a stable slug and the database defaults to published. Save through Eloquent, then redirect to the named projects.index route so Inertia receives the updated list.
4. **FormKit.** In `resources/js/app.ts`, import plugin and defaultConfig from @formkit/vue. Register them in withApp using `app.use(plugin, defaultConfig())`. In ManageProjects.vue, add an Add Project button and a FormKit form with named text inputs for title and category, a textarea for description, optional URL and a submit action. Give title a required rule. Use Vue state to open, clear and close the form.
5. **Connect.** Import router from @inertiajs/vue3. On valid submit, call `router.post('/admin/projects', data, options)`. Include the named values, display server errors and close only on success. Show the path matching the Laravel route. Rebuild assets if Vite is off.
6. **Verify.** Save without a title, show the validation message and refresh to confirm the same count. Then submit a clearly named test project, show it in Manage Projects, open the public site in another tab and refresh. Explain why the same record survives reload. Commit the work on recording/add-project. Leave the preserved branch alone.

Study the example in main before recording. Avoid replaying commits or pasting a completed feature as live implementation.

## Part 2 · Walk through the completed main application

1. Open the public portfolio signed out. Show the profile, skills, education and experience, both themes and the latest saved project list. Open a detail page. Explain concept labels.
2. Send a sample contact message. Open /admin/projects as a guest, show the sign-in redirect and pause capture while entering credentials.
3. Open Dashboard Overview, show the project and unread counts, then select Manage Projects from the sidebar. Keep the right content panel visible.
4. Add a published example. Refresh the public tab. Edit its title and refresh again. Demonstrate search, the category filter and a draft if time permits. Cancel a deletion once, confirm it, then refresh the public tab to show removal.
5. Open Inbox, select the sample and mark it as read. Refresh to show the changed count. Sign out. If deployed and verified, include the actual hosted URL and repeat the core checks there.
6. Play back both parts in order. Check audio, screen legibility and sharing permissions from another account. Submit the repository link and the video link. Grant the instructor access for a private repository.
