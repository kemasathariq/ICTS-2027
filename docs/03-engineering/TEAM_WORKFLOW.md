# Team Workflow: Board, Issues, Pull Requests and Dev Log

How Thoriq and Ferel track work. Keep it simple and keep it current.

## The four pieces

| Piece | Answers the question | Where |
|---|---|---|
| Issue | What needs doing, and why? | GitHub Issues |
| Board | What state is each issue in? | GitHub Projects (kanban) |
| Pull request | How was it done, and was it reviewed? | GitHub Pull Requests |
| Dev log | What happened, what was decided, what was tested? | [DEVELOPMENT_LOG.md](../DEVELOPMENT_LOG.md) |

Flow: one issue, one branch, one pull request. The PR says `Closes #N`, so the issue closes when the PR merges and the board moves it to Done. After merging, add an entry to the dev log.

## Board columns

Backlog, Ready, In progress, In review, Blocked, Done.

- **Backlog**: known work, not yet prioritised.
- **Ready**: clear enough to start, nothing blocking it.
- **In progress**: someone is working on it. Only one person per issue.
- **In review**: PR is open and waiting for the other person.
- **Blocked**: waiting on something outside our control. Say what in a comment.
- **Done**: merged, or decided and recorded.

## Labels

- Area: `area/frontend`, `area/backend`, `area/devops`, `area/content`, `area/docs`.
- Blockers: `blocked/chair` (waiting on the General Chair), `blocked/access` (waiting on a server, account or username), `status/blocked`.
- Owner: `owner/thoriq`, `owner/ferel`. Also set the GitHub assignee.
- Phase: `phase/1-foundation`, `phase/2-content`, `phase/3-qa`.
- `needs-chair-approval`: any new UI or architecture direction. It goes to the General Chair as a proposal with supporting data before we adopt it.

## Rules

1. Every piece of work has an issue before a branch exists.
2. Branch names: `feature/...`, `fix/...`, `docs/...`, `content/...`, `chore/...`, `architecture/...`. Never use personal or tool names in branch names.
3. The author does not merge their own PR. The other person reviews.
4. Never state conference facts that the Chair has not confirmed. Use "To be announced".
5. Do not change Vercel or cPanel settings without agreement from both of us.
6. Each merged PR gets a dev log entry: changes, files, decisions, tests and results, outstanding items. See the existing entries for the format.

## Environments and release flow

| Environment | Branch | Link | Who looks at it |
|---|---|---|---|
| Preview (per PR) | any `feature/`, `fix/`, `docs/` branch | Vercel posts a link on each PR | Thoriq and Ferel, while reviewing |
| Staging | `staging` | https://icts-2027-staging.vercel.app | General Chair, before approval |
| Production | `main` | https://icts-2027-preview.vercel.app (Vercel, interim); later cPanel `elib.its.ac.id/conf/icts/` | Participants and the public |

```
feature/... --PR, reviewed by the other person--> staging --Chair approves, release PR--> main
```

1. Branch from `staging` for new work. Open the PR into `staging`.
2. The other person reviews and merges into `staging`. The staging link updates by itself.
3. Send the Chair the staging link and list what changed (use the dev log entry).
4. After the Chair approves, open a release PR from `staging` into `main`, titled `release: <date> <summary>`. Merging it updates production.
5. Urgent fix on production: branch `fix/...` from `main`, PR into `main`, then merge `main` back into `staging` so the two stay in step.

Both links are public (Vercel Authentication is off). Never put unconfirmed conference facts on either one.

## One-time setup the repository owner does in the GitHub web UI

Creating a Projects board needs the GitHub GraphQL API, which automated sessions here cannot use, so the board is created by hand:

1. Profile or repo, Projects, New project, template Board. Name it "ICTS 2027 Website".
   Branch rules for `main` and `staging` (require a PR with 1 approval, block force pushes) need GitHub Pro or a public repository. On the current plan they are a team agreement; see [GITHUB_SETUP.md](GITHUB_SETUP.md#2-branch-protection-for-main-and-staging-recommended).
2. Rename the Status options to: Backlog, Ready, In progress, In review, Blocked, Done.
3. Add the fields Owner (Thoriq, Ferel) and Phase (1 to 3), optional.
4. In the project, Workflows, turn on "Auto-add to project" for this repository, and "Item closed" to set Done.
5. Link the project to the repository (Project settings, Manage access, or repository Projects tab).
6. Add all open issues once.

Docs: [About Projects](https://docs.github.com/en/issues/planning-and-tracking-with-projects/learning-about-projects/about-projects).
