# Playbooks

Short, step-by-step guides for each kind of task. Each playbook says when to use it, the steps, the checks before a PR, and the rules that must not be broken.

| Playbook | Use it for | Status |
|---|---|---|
| Frontend | Blade views, Tailwind, responsive layout, accessibility | Drafted, waiting for Thoriq's review |
| Backend | Laravel routes, configuration, upgrades | Drafted, waiting for Thoriq's review |
| DevOps | Vercel, cPanel, CI, environments | Drafted, waiting for Thoriq's review |
| Docs and dev log | Writing docs, dev log entries, decision records | Drafted, waiting for Thoriq's review |
| QA | Tests, screen-size checks, release checks | Drafted, waiting for Thoriq's review |
| Content facts check | Any conference fact on the site (dates, fees, people) | Drafted, waiting for Thoriq's review |

Rules shared by every playbook:

1. Never publish a conference fact that the General Chair has not confirmed. Write "To be announced".
2. Work on a branch, open a PR into `staging`, and get the other person's review.
3. Every merged PR gets a [DEVELOPMENT_LOG.md](../DEVELOPMENT_LOG.md) entry.
