# Decisions

One file per decision, so anyone can see what was decided, why, and who approved it.

## Types

| Type | File name | Use it for | Approved by |
|---|---|---|---|
| RFC (Request for Comments, a written proposal) | `RFC-0001-short-title.md` | A new UI or architecture direction that needs the General Chair | General Chair |
| ADR (Architecture Decision Record, a short record of a decision already made) | `ADR-0001-short-title.md` | Technical choices inside the approved direction | Thoriq and Ferel |

Rule: every new UI or architecture direction goes to the General Chair as an RFC with supporting data before we adopt it.

## RFC template

```markdown
# RFC-000N: <title>
Status: Draft | Sent to Chair | Approved | Rejected
Date: YYYY-MM-DD. Authors: <names>

## Problem
## Options (at least 2), with trade-offs
## Recommendation and supporting data (sources)
## Migration cost and effort
## Rollback plan
## Decision (filled in after the Chair answers): who, when, what
```

## Index

| ID | Title | Status | Link |
|---|---|---|---|
| RFC-0001 | Website modernization | Draft, in PR #22 | Moves into this folder when PR #22 is merged |
| ADR-0001 | Staging branch per environment | Accepted 2026-12-08 (Thoriq) | [TEAM_WORKFLOW.md](../03-engineering/TEAM_WORKFLOW.md#environments-and-release-flow) |
