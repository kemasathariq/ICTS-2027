# Contributing

## Workflow

Inspect, document, propose, review, get approval, implement, test, document results.

1. Open or pick an issue (use the templates). Assign an owner: Thoriq or Ferel.
2. Create a branch from `staging` (see [TEAM_WORKFLOW.md](docs/03-engineering/TEAM_WORKFLOW.md) for the full flow):
   - `feature/<short-name>` new feature or UI work
   - `fix/<short-name>` bug fix
   - `content/<short-name>` conference information
   - `docs/<short-name>`, `ci/<short-name>`, `chore/<short-name>`, `architecture/<short-name>`
   - Never use personal or tool names in branch names.
3. Commit with [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/):
   `feat(header): add accessible mobile menu`, `content(committee): add 2027 general chair`.
4. Open a pull request into `staging`. Fill in the template. CI must pass. One approving review from the other developer.
5. Content that is official conference information needs General Chair approval, recorded in the PR.
6. Merge into `staging` and delete the branch. After the General Chair approves on the staging link, open a release PR from `staging` into `main`.

## Rules

- Never commit `.env`, credentials, backups or personal data.
- Never force-push to `main` or `staging`. Never rewrite shared history.
- Commits are authored by the person responsible for the work, with their own GitHub identity.
- Never publish unconfirmed conference information. Use "To be announced".
- Update [DEVELOPMENT_LOG.md](docs/DEVELOPMENT_LOG.md) in every PR that changes behaviour, content or infrastructure.
- Keep code compatible with PHP 8.0 and 8.2 until the upgrade is approved.

## Development log entry format

```markdown
### YYYY-MM-DD, <phase>, <author>
- Changes: what and why
- Files: paths
- Decisions: what was decided, by whom
- Issues found:
- Tests: commands run and results
- Outstanding:
```
