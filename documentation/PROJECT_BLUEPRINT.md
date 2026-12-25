# Rammel Haya · Portfolio 1.0

IT 110 Web Systems and Technologies, Caraga State University

## Scope and provenance

The three-page instructor guide governs acceptance. It permits Add or Edit for the recording. The chosen feature is Add. The contact inbox is a completed bonus and online hosting is pending. The University Store Finder demo was unavailable. Architecture follows [Laravel’s Vue starter kit](https://laravel.com/docs/13.x/starter-kits), upstream commit `3ee5f4b`. The official installer excluded registration and retained Fortify authentication, recovery, email verification, two-factor authentication, password confirmation and passkeys.

The original portfolio arrived as the existing sibling Git folder `my-portfolio/`, with HTML, CSS and four assets. It contained no JavaScript or CV. No source ZIP was present. Both the folder and instructor PDF remain untouched in the parent workspace. The application has its own Git repository. Documentation, reports and evidence live inside it to keep the README portable.

| Content                                             | Decision                                                                                                                                                          |
| --------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Name, title and two AI project subjects             | From the brief and CV. No release or clinical outcome is implied.                                                                                                 |
| Student status, learning, skills, academic concepts | Adapted from index.html. Roles, awards and updated skills come from the supplied CV.                                                                              |
| Portrait and original static website                | Original profile.png and project1.png reused. The other two images show sample interfaces. Neutral labeled line art avoids implying they are implemented screens. |
| Social contact                                      | The existing remote identifies the GitHub account. The original project anchors had no destination. Details now use local slugs. No invented external URLs.       |

## Request paths

- `routes/web.php` dispatches to controllers in `app/Http/Controllers`. PortfolioController reads published records ordered by update time and ID. Each refresh reads SQLite. ProjectDetail rejects a draft even for an owner. The protected image response permits owners to preview their drafts.
- The owner gate in AppServiceProvider runs before verified management access. ProjectPolicy and MessagePolicy enforce resource permissions. The kit settings pages pertain to the signed-in user's own account. No public registration route exists. Provisioning uses CreateOwner and a unique nullable database flag.
- DashboardController computes counts. The starter AppSidebarLayout retains its navigation and right-hand panel. ManageProjects uses a local search over the owner's small project set. ProjectForm uses FormKit for both modes. Updates use a POST with method override for multipart uploads. The server validates before persistence and generates stable slugs. Replacement and deletion remove obsolete private uploads.
- ContactForm submits through Inertia. ContactRequest checks the fields. The per-IP limit is five attempts per minute. MessageController only returns names and summary metadata in the list, with a selected message in a separate prop. Opening does not mark it read. The owner's explicit action records the first read time.
- Laravel handles sessions, password hashing and request forgery protection. Eloquent queries, fillable lists, Vue interpolation, server HTTP(S) validation and client link parsing constrain stored input. No raw HTML renderer is used for visitor content. Uploaded images pass size, MIME and dimension checks and are served privately with nosniff.
- PHPUnit uses in-memory SQLite. The browser runner creates a temporary file database with random keys and credentials, starts PHP on loopback port 8179 and removes its fixtures when finished. It restarts the server before the public persistence check.

## Limits

Lists are loaded in full for a small personal portfolio. Large collections would need pagination. The interface supports local demos and single-host deployment. A live remote, instructor access, video and hosting require external action. See [the acceptance matrix](REQUIREMENTS_TRACEABILITY.md).
