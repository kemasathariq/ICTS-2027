# Playbook: Docs and dev log

Use when writing or updating documentation, the dev log or decision records.

## Know first
- Doc map and folder rules: [README.md](../../README.md#documentation-map).
- One dev log file: [DEVELOPMENT_LOG.md](../DEVELOPMENT_LOG.md), newest entry at the top.
- Decisions: [05-decisions/](../05-decisions/README.md) (RFC for Chair decisions, ADR for team decisions).

## Steps
1. Put a new doc in the folder for its topic and add a row to the README map.
2. Dev log entry for every merged PR:
   ```markdown
   ### YYYY-MM-DD, <short title>, <author>
   **Changes** what and why, with file paths
   **Decisions** what was decided and by whom
   **Tests** commands run and results (exact numbers)
   **Outstanding** what is left, who owns it
   ```
3. Older log entries are history: do not rewrite them when paths change.
4. Use relative links between docs and check they resolve.
5. Label claims when it matters: Confirmed, Sourced (with link), Inference, Proposed, Open.

## Rules
- Facts and failures, not only wins. Short sentences, no em dashes, explain jargon.
