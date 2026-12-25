# Final validation · IT 110

**Local application ready for owner setup and recording.** External submission remains open. The [requirements and rubric matrix](../documentation/REQUIREMENTS_TRACEABILITY.md) maps the guide to specific implementation paths and proof. Point weights are the instructor's, with no predicted grade.

| Area             | Verified result                                                                                                                                                                                                                                                        |
| ---------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Original sources | Read all three guide pages and inspected the existing portfolio repository, HTML, CSS and four images. No original archive was located. Both supplied sources remain in place.                                                                                         |
| Setup            | Official Vue kit, PHP extension checks, current project-local Composer and compatible Node. Locked packages validated. Windows helper and the local HTTP server were exercised.                                                                                        |
| Data             | Six migrations and five portfolio summaries. Separate browser and unit-test databases. Uploaded preview and new public record survived server restart.                                                                                                                 |
| Public pages     | Guest access, original portrait, project details, published-only ordering, responsive navigation, grid/list selection, persistent theme and working contact form.                                                                                                      |
| Owner workspace  | Starter sidebar, authenticated dashboard, filters, image preview, both FormKit modes, server validation and deletion confirmation. Inbox detail, marking read and unread count verified.                                                                               |
| Security         | Owner account provision and hash checked, registration off, guest redirects, non-owner denial, tokenless 419, upload checks, draft controls, throttling, HTTP(S) link checks and mass-assignment protection exercised. Dependency audits returned no known advisories. |
| Quality          | [PHPUnit](phpunit.json), [PHPStan](phpstan.json), Pint, Vue type checking, frontend lint and production compilation passed. [Edge results](browser-results.txt) and 14 actual screenshots cover the core workflow.                                                     |
| Demonstration    | Pre-create checkpoint a868a5c preserved. [Recording guide](../documentation/VIDEO_DEMONSTRATION_GUIDE.md) follows the required two-part order.                                                                                                                         |

## Decisions and open work

- All personal fields come from the brief and static site. No fabricated employment, CV, GitHub project links or product screenshots. The AI projects use only the supplied scope. Academic concepts are identified.
- No real owner credentials were supplied or embedded. Run the interactive owner command once before signing in. Use SMTP before relying on emailed account recovery. Review the profile and any new content before sharing.
- A hosted URL, hosted CRUD verification, repository access and personal video cannot be attested locally. No account was created externally. The instructor still needs the repository and video links. If hosting is authorized later, verify persistent storage and follow [the deployment steps](../documentation/DEPLOYMENT_GUIDE.md).
- The app is intended for a single owner and a small portfolio. Browser coverage is local Edge. Test scope and remaining limitations are in [the test report](TEST_REPORT.md).
