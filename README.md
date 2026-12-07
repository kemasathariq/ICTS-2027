# ICTS 2027 Website

Official website of the **International Conference on Information and Communication Technology and Systems (ICTS) 2027**, 29 to 30 September 2027, Lombok, Indonesia.

> Status (2026-12-08): content updated to ICTS 2027 and mobile header fixed. Visual redesign waits for General Chair approval.

## Environments

| Environment | Branch | Link | For |
|---|---|---|---|
| PR preview | any work branch | Vercel posts a link on each PR (changes every time) | Thoriq and Ferel, while reviewing |
| Staging | `staging` | https://icts-2027-staging.vercel.app | General Chair review before release |
| Production (interim) | `main` | https://icts-2027.vercel.app | Public, until cPanel is back |
| Production (final) | `main` | `elib.its.ac.id/conf/icts/` (cPanel, currently down) | Public |

Flow: `feature/...` → PR into `staging` → Chair approves on the staging link → release PR `staging` → `main`. Details in [TEAM_WORKFLOW.md](docs/03-engineering/TEAM_WORKFLOW.md).

## New here?

1. Read [docs/01-project/ONBOARDING.md](docs/01-project/ONBOARDING.md): access, read order, running the site, current state, your first PR, sending work to the Chair.
2. If you use an AI assistant, it must follow [AGENTS.md](AGENTS.md).

## Documentation map

Start with the row that matches what you need. Every doc lives in one folder by topic.

| Folder | Doc | Answers | Read it when |
|---|---|---|---|
| `docs/01-project/` | [ONBOARDING.md](docs/01-project/ONBOARDING.md) | How do I get access, run the site and ship my first change? | Your first day, before anything else |
| | [PROJECT_OVERVIEW.md](docs/01-project/PROJECT_OVERVIEW.md) | What is this project, who is on it, which phase are we in? | Your first day, after onboarding |
| | [CHAIR_REVIEW_PACKAGE.md](docs/01-project/CHAIR_REVIEW_PACKAGE.md) | What does the General Chair need to decide? | Before meeting the Chair |
| | [CONTENT_INVENTORY.md](docs/01-project/CONTENT_INVENTORY.md) | Which conference facts are confirmed, and by whom? | Before changing any page text |
| `docs/02-design/` | [DESIGN_SYSTEM.md](docs/02-design/DESIGN_SYSTEM.md) | Which colors, fonts and components do we use? (proposal) | Before UI work |
| | [RESPONSIVE_AUDIT.md](docs/02-design/RESPONSIVE_AUDIT.md) | How does the site behave on phones, tablets and desktops? | Before layout fixes |
| `docs/03-engineering/` | [ARCHITECTURE.md](docs/03-engineering/ARCHITECTURE.md) | How is the code built, and what is technical debt? | Before code changes |
| | [TEAM_WORKFLOW.md](docs/03-engineering/TEAM_WORKFLOW.md) | How do issues, the board, branches, PRs and releases work? | Before starting any task |
| | [GITHUB_SETUP.md](docs/03-engineering/GITHUB_SETUP.md) | Which GitHub settings, labels and rules are in place? | When changing repo settings |
| `docs/04-operations/` | [DEPLOYMENT.md](docs/04-operations/DEPLOYMENT.md) | How do Vercel and cPanel deployments work? | Before deploying or changing hosting |
| `docs/05-decisions/` | [README.md](docs/05-decisions/README.md) | What was decided, why, and by whom? | Before proposing a new direction |
| `docs/playbooks/` | [README.md](docs/playbooks/README.md) | Step-by-step guides per role (frontend, backend, devops, docs, QA, content) | When you do that kind of task |
| `docs/` | [DEVELOPMENT_LOG.md](docs/DEVELOPMENT_LOG.md) | What changed, when, and what was tested? | After every merged PR |
| root | [AGENTS.md](AGENTS.md) | Rules any AI assistant must follow in this repo | Before using an AI assistant here |
| root | [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md), [CHANGELOG.md](CHANGELOG.md) | Team rules, security reporting, release notes | As needed |

## Stack

Laravel 9.52.5 (PHP 8.0 on cPanel), Blade views, Tailwind CSS (currently via CDN). No database. Paper submission and registration happen on EDAS.

## Run locally

```bash
# Local PHP 8.0 to 8.2 with Composer (the path CI checks on every PR)
cd public_html/conf/icts
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
# open http://127.0.0.1:8000
```

`docker-compose.yml` is untested and does not run `composer install`; run the steps above first if you try it.

The lock file does not install on PHP 8.3 or newer (`nette/schema` limit). Use PHP 8.0 to 8.2.

## Tests

```bash
cd public_html/conf/icts
php vendor/bin/phpunit
```

## Team

Thoriq and Ferel: full-stack development and operations.
