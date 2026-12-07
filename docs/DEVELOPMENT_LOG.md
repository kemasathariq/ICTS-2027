# Development Log

Newest entry first. Format in `CONTRIBUTING.md`.

### 2026-12-07, CI follow-up on PR #1, Thoriq

**Changes**
- `ci.yml`: Pint and composer audit jobs now always finish green and report findings as a warning annotation plus job summary, instead of showing a red X. Reason: on the first CI run (head `4912721`) both jobs showed as failed even though they were meant to be non-blocking, which made the PR look broken.

**Tests**
- First CI run on GitHub: Repository hygiene, Tests (PHP 8.0) and Tests (PHP 8.2) passed. Pint and Dependency audit failed as expected (known baselines).
- Report-only shell logic run locally: both steps exit 0 and print the warning (audit: 86 advisories, 16 packages).

**Issues found**
- An existing Vercel project `icts-2026-preview` is connected to this repo. It built PR #1 as "Ready", but the deployment returns `404 NOT_FOUND` at `/`, because no PHP runtime or root directory is configured. It needs the setup in `DEPLOYMENT.md` before it serves the site.

### 2026-12-07, Phase 0 to 3 (initialization), Thoriq

**Changes**
- Added documentation set: `docs/PROJECT_OVERVIEW.md`, `ARCHITECTURE.md`, `CONTENT_INVENTORY.md`, `RESPONSIVE_AUDIT.md`, `DESIGN_SYSTEM.md`, `DEPLOYMENT.md`, `GITHUB_SETUP.md`, `CHAIR_REVIEW_PACKAGE.md`, this log.
- Added GitHub scaffolding: `.github/workflows/ci.yml`, `.github/workflows/scheduled-audit.yml`, `.github/dependabot.yml`, PR template, 3 issue forms, `CODEOWNERS`.
- Added root `README.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`, root `.gitignore`.
- Added audit evidence: `docs/assets/audit/*.png` and `metrics-2026-12-07.json`.
- **No application code changed.** No commit, push or deployment made in this phase.

**Files affected**: all new files listed above. Nothing under `public_html/` was modified.

**Decisions**
- Interim hosting recommendation: Vercel with the community `vercel-php@0.6.2` runtime (PHP 8.2), because the current lock file cannot install on PHP 8.3 or newer. Needs team confirmation.
- CI tests PHP 8.0 (cPanel) and 8.2 (Vercel). Pint and composer audit are non-blocking until baselines are fixed.
- Framework upgrade target, if approved: Laravel 13 (security fixes to 17 Mar 2028), since Laravel 12 security support ends 24 Feb 2027, before the event.

**Issues identified**
- Repository holds the 2023 site. Production had partial 2025 content that is not in git.
- Production server down (`504 Gateway Time-out`, nginx/1.10.3, about 18:14 UTC).
- No viewport meta tag, no mobile menu, sticky header up to 51 % of a tablet screen, horizontal overflow on `/committee`.
- 86 composer advisories across 16 packages. EOL Laravel 9 and PHP 8.0.
- Whole Laravel app inside the cPanel web root, possible exposure of `.env` and logs (to verify when server returns).
- Broken link `rundown.blade.php:148`.

**Tests performed and results**
- `composer install` on PHP 8.3.6: **failed**, `nette/schema v1.2.3 requires php <8.3`. Repeated with `--ignore-platform-reqs` for local audit only.
- `php artisan route:list`: 5 web routes plus `api/user`, Sanctum and Ignition routes.
- HTTP check via `php artisan serve`: `/`, `/committee`, `/guidelines`, `/registration`, `/program-schedule` returned 200, unknown path 404.
- `php vendor/bin/phpunit`: OK, 2 tests, 2 assertions (example tests only).
- `php vendor/bin/pint --test`: **failed** on 4 files (`app/Console/Kernel.php`, `app/Http/Middleware/RedirectIfAuthenticated.php`, `index.php`, `routes/web.php`).
- `composer audit --locked`: 86 advisories, 16 packages.
- Playwright render of 5 pages at 8 widths: results in `docs/assets/audit/metrics-2026-12-07.json`.
- Vercel entry file simulation with PHP built-in server and `/tmp` environment variables: 200 on 3 pages, 404 on unknown path. Not a real Vercel deployment.
- New workflow YAML files parsed with Python `yaml.safe_load`: OK. The hygiene checks in `ci.yml` were run locally against the repo: pass. Workflows themselves have not run on GitHub yet.

**Outstanding**
- Chair review of `CHAIR_REVIEW_PACKAGE.md`.
- cPanel access or backup for the 2025 version.
- Full committee data (pending, see `CONTENT_INVENTORY.md`).
- Team decision on Vercel account, repository rename, branch protection.
- Commit and push of this documentation, after the team approves.

## 2026-12-07: Collaboration tooling

**Changes**
- Created labels (area, blocked, owner, phase, needs-chair-approval) and issues #6 to #16 for every open task, assigned to Thoriq. Ferel's issues get the `owner/ferel` label and assignee once the GitHub username is known (#9).
- Added `docs/TEAM_WORKFLOW.md` (how board, issues, PRs and this log fit together) and linked it from `README.md` and `docs/GITHUB_SETUP.md`.

**Decisions**
- None needed from the Chair.

**Outstanding**
- The Projects board must be created in the GitHub web UI by the repository owner. Steps are in `docs/TEAM_WORKFLOW.md`, because Projects needs the GraphQL API, which was not available to the automated session.

**Update, same day:** Ferel's GitHub username (`ibrahimferel`) received. Added to `.github/CODEOWNERS`. Still manual: invite Ferel as collaborator with Write access (`docs/GITHUB_SETUP.md` section 3), since a CODEOWNERS entry only works for users with write access.

**Update, same day:** repository renamed to `ICTS-2027`. Updated the security advisory link in `.github/ISSUE_TEMPLATE/config.yml` and `docs/GITHUB_SETUP.md` section 7. Remaining 2026 references: the Vercel project name `icts-2026-preview`, and `docs/CONTENT_INVENTORY.md` source row S1, which cites the repo as it was named when read. Page content still says ICTS 2023 and is updated under the content issue, after the Chair answers.
