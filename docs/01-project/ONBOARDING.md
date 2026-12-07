# Onboarding: start here

For a new team member (first reader: Ferel). If you read this page and the docs it links, in order, you should be able to make your first change and send it to the General Chair without asking anyone. If something here is wrong or missing, fix this page in your first PR.

Last updated: 2026-12-08.

## 1. Words used in these docs

| Word | Meaning here |
|---|---|
| PR (pull request) | A request on GitHub to merge one branch into another. The other developer reviews it first. |
| Staging | The branch `staging` and its website https://icts-2027-staging.vercel.app. A "rehearsal" copy of the site where the General Chair checks changes before the public sees them. |
| Production | The branch `main` and the public website. Interim: https://icts-2027.vercel.app. Final: `elib.its.ac.id/conf/icts/` on cPanel (down since December 2026). |
| PR preview | A temporary link Vercel posts on each PR. Changes on every push. For the two developers only. |
| RFC (request for comments) | A short proposal document for a new direction, sent to the General Chair to decide. |
| ADR (architecture decision record) | A short note of a decision that was made and why. |
| Dev log | [DEVELOPMENT_LOG.md](../DEVELOPMENT_LOG.md), one entry per merged change. |
| EDAS | The external system where authors register, submit papers and pay. The website only links to it. |
| Blade | Laravel's template language. Each page is a `.blade.php` file. |

## 2. Get access (one time)

- [ ] Accept the GitHub invitation to `kemasathariq/ICTS-2027` (check your GitHub notifications or email). Thoriq sends it from Settings, Collaborators.
- [ ] Ask Thoriq to add you to the Vercel team that owns the project `icts-2027`, if you need to read build logs. Not needed to see the websites, which are public.
- [ ] Open the project board linked on the repo's Projects tab, if Thoriq has created it. See [TEAM_WORKFLOW.md](../03-engineering/TEAM_WORKFLOW.md).
- [ ] Set your git identity on your machine to your own name and the email linked to your GitHub account (`git config user.name`, `git config user.email`).

## 3. Read in this order (about 45 minutes)

1. [README.md](../../README.md): the environments table and the docs map.
2. [PROJECT_OVERVIEW.md](PROJECT_OVERVIEW.md): event facts, team, phases and status.
3. [CONTENT_INVENTORY.md](CONTENT_INVENTORY.md): which facts are confirmed. Anything not confirmed shows "To be announced".
4. [TEAM_WORKFLOW.md](../03-engineering/TEAM_WORKFLOW.md): issues, board, branches, PRs, releases.
5. [CONTRIBUTING.md](../../CONTRIBUTING.md) and [AGENTS.md](../../AGENTS.md): the hard rules. AGENTS.md is also what any AI assistant must follow if you use one.
6. [ARCHITECTURE.md](../03-engineering/ARCHITECTURE.md): how the code is built and what the technical debt is.
7. [CHAIR_REVIEW_PACKAGE.md](CHAIR_REVIEW_PACKAGE.md): what the General Chair still has to decide.
8. The playbook for your first task, in [docs/playbooks/](../playbooks/README.md).

## 4. Run the site on your machine

You need PHP 8.0, 8.1 or 8.2 and Composer. PHP 8.3 or newer will not install the locked packages (the `nette/schema` package limits it). CI runs these same steps on PHP 8.0 and 8.2, so this path is checked on every PR.

```bash
git clone https://github.com/kemasathariq/ICTS-2027.git
cd ICTS-2027/public_html/conf/icts
composer install
cp .env.example .env
php artisan key:generate
php vendor/bin/phpunit      # expect: OK, all tests pass
php artisan serve           # open http://127.0.0.1:8000
```

Docker: `docker-compose.yml` exists but has not been tested end to end. It does not run `composer install`, so run the steps above first. Prefer native PHP.

## 5. Current state (2026-12-08)

Done:
- Content updated from ICTS 2023 to ICTS 2027 (only confirmed facts).
- Mobile header fixed (shared header in `resources/views/partials/nav.blade.php`), fonts Poppins and Space Grotesk.
- Vercel: production, staging and PR previews work, no login needed.
- Staging flow, CI, docs structure, AGENTS.md and playbooks.

Waiting:
- General Chair decisions on the review package and on RFC 0001 (PR #22). The visual redesign does not start before that.
- Full committee data, fees and important dates (issue #8).
- cPanel access or a backup of the old server (issue #7).

Open issues that are already done in code and only need closing by Thoriq: #10 (Vercel 404), #11 (mobile header), #13 (content to 2027).

Good first tasks that do not need the Chair: #14 (replace Tailwind CDN with a build step) and #15 (QA at 8 widths). #12 (shared Blade layout) is a refactor without visual change; check with Thoriq first because it carries the `needs-chair-approval` label.

## 6. Your first change, step by step

```bash
git switch staging && git pull
git switch -c feature/<short-topic>      # or fix/, docs/, content/, chore/
# make the change, then:
cd public_html/conf/icts && php vendor/bin/phpunit
```

1. Add an entry at the top of [DEVELOPMENT_LOG.md](../DEVELOPMENT_LOG.md).
2. Commit with a clear message, push, and open a PR **into `staging`** (not `main`).
3. Open the PR preview link Vercel posts on the PR. Check a phone width and a desktop width.
4. Ask the other developer for review. Merge after approval and green CI.
5. The staging link updates by itself within a few minutes.

## 7. Send a change to the General Chair

1. Make sure the change is merged into `staging`.
2. Send the Chair the staging link https://icts-2027-staging.vercel.app and two or three lines: what changed, what to check, what you need decided. For big decisions, attach or link [CHAIR_REVIEW_PACKAGE.md](CHAIR_REVIEW_PACKAGE.md) or the RFC.
3. Record the answer: in the issue, and for decisions in [docs/05-decisions/](../05-decisions/README.md).
4. After approval, open a release PR from `staging` into `main`. Production updates when it merges.

## 8. When something breaks

- Build fails on Vercel: see [DEPLOYMENT.md](../04-operations/DEPLOYMENT.md). Old branches without `vercel.json` fail; merge `staging` into them.
- Production is wrong: roll back in Vercel (promote the previous deployment), then fix with a `fix/` branch. Steps in [devops.md](../playbooks/devops.md).
- Unsure about a fact on a page: do not guess. Write "To be announced" and ask Thoriq or the Chair.
