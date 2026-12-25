# Test report · version 1.0

## Automated checks

| Check                                       | Result                                                                                                                                                                            |
| ------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [PHPUnit](phpunit.json) via Laravel         | 51 passed, 345 assertions using SQLite in memory                                                                                                                                  |
| [PHPStan](phpstan.json) with Larastan       | Level 7, zero errors                                                                                                                                                              |
| Laravel Pint                                | Test mode passed                                                                                                                                                                  |
| Vue TypeScript                              | vue-tsc --noEmit passed                                                                                                                                                           |
| Vite Plus                                   | Formatting and linting passed, production build succeeded                                                                                                                         |
| Package audits                              | Composer reported no advisories. npm reported zero vulnerabilities including dev packages                                                                                         |
| Dependency setup                            | Composer lock validated, Windows installation helper completed, six migrations applied                                                                                            |
| [Browser verification](browser-results.txt) | Edge 159.0.4402.78 and Playwright 1.66.1 on Windows. No unexpected console, page or HTTP errors                                                                                   |
| Accessibility                               | axe-core Playwright integration 4.14.1 with WCAG 2.0 and 2.1 A and AA tags. Zero automated violations on the desktop public page and dashboard. This is a limited automated check |

## Scenarios and evidence

The runner starts a local PHP server on 8179 with a disposable SQLite file, isolated image storage and generated accounts. In the working database the initial five summaries remain and no credentials or sample messages were provisioned.

| Width | Public                                 | Dashboard                                  | Projects                            |
| ----- | -------------------------------------- | ------------------------------------------ | ----------------------------------- |
| 390   | [Phone](../evidence/public-390.png)    | [Overview](../evidence/dashboard-390.png)  | [List](../evidence/manage-390.png)  |
| 768   | [Tablet](../evidence/public-768.png)   | [Overview](../evidence/dashboard-768.png)  | [List](../evidence/manage-768.png)  |
| 1440  | [Desktop](../evidence/public-1440.png) | [Overview](../evidence/dashboard-1440.png) | [List](../evidence/manage-1440.png) |

- Verified no horizontal overflow in captured views. Toggled the mobile menu, navigated to Projects, switched list/grid views, opened details and checked internal links, anchors and loaded images. The existing external GitHub profile returned HTTP 200 separately. [Dark mode](../evidence/public-dark.png) remained selected across a reload. Browser QA used reduced motion.
- Empty contact fields produced errors. A valid message reached the owner. A tokenless API-style POST to the web contact route returned 419. Five allowed submissions and a sixth throttled response were tested separately in PHPUnit.
- The unauthenticated project route led to sign-in. The owner returned to the requested page after authenticating, opened Overview via the mobile drawer and selected Manage Projects from the sidebar. A signed-in non-owner received 403 on projects and inbox. Direct writes by guests and members are covered in the feature suite.
- [A missing title](../evidence/validation-390.png) showed an error and the five-record count survived refresh unchanged. [Mobile project creation](../evidence/project-form.png) included a real image upload. Search and category filtering worked. Restarting PHP retained the record and image. Edited title and deletion were each checked after public refresh. Delete cancellation was exercised first.
- [Inbox detail](../evidence/inbox.png) displayed the message. Marking it read reduced the unread count to zero after reload. The first read time is stable in tests. Logout completed.
- ProjectCrudTest additionally covers malicious URL schemes and credentials, disallowed mass assignment, invalid booleans and technologies, invalid images, stale file cleanup, stable slugs, private draft image access and failed edits. PortfolioTest checks ordering and draft exclusion. OwnerTest checks provisioning, hashing, sign-in, registration denial and role protection.

## Defects found and corrected

The starter mobile drawer stayed open after navigation. An Inertia listener now closes it. The initial scan flagged muted contrast and an accessible name mismatch on the wordmark. Both were corrected before recapture. The form now focuses the first invalid field. Type checking exposed a Vue preview binding issue and an immutable date assignment. Both were resolved. Windows sandbox restrictions initially prevented cache generation and PHP upload temporary files. The cache helper and a normal Windows test process resolved those failures.

The checks above used local Edge and automated tests. Real mail delivery, hardware passkey enrollment and cross-browser certification remain untested. See [the README](../README.md) for reproduction.

## Hosted verification

- Render Free reported a successful deployment, and the service health endpoint returned HTTP 200. The public portfolio showed five projects and loaded the portrait and both project screenshots. Signed-out access to project management redirected to login. [Live portfolio](https://rammel-haya-portfolio.onrender.com)
- The owner confirmed successful sign-in and project create, read, update and delete on the hosted site.
- The owner's hosted inbox screenshot showed one received message with a read timestamp and zero unread messages.
- The owner confirmed adding a project with an image successfully on the hosted site.
- Persistence of uploaded images across a service restart has not been tested.
