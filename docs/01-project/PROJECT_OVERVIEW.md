# Project Overview, ICTS 2027 Website

Last updated: 2026-12-08. New team member? Start with [ONBOARDING.md](ONBOARDING.md).

## Event (confirmed facts only)

- International Conference on Information and Communication Technology and Systems (ICTS) 2027
- 29 to 30 September 2027, Lombok, Indonesia
- Slogan: "Empowering the Future through Intelligent and Connected Technologies"
- General Chair: Dr. Kelly Rossa Sungkono, S.Kom., M.Kom.
- Technical Program Committee: Nurul Fajrin Ariyani, S.Kom., M.Sc.
- Student Committee: Ibrahim Ferel (ITS, Indonesia), Kemas Muhammad Athariq (ITS, Indonesia)
- Fees, important dates and full committee: **pending**. See [CONTENT_INVENTORY.md](CONTENT_INVENTORY.md).

## Objective

Turn the previous ICTS site into a modern, responsive, accessible and credible ICTS 2027 site, without inventing information and without replacing the stack unless approved.

## Team

| Person | Role |
|---|---|
| Thoriq | Full-stack developer and operations |
| Ferel | Full-stack developer and operations |
| General Chair | Approves official content and major design decisions |

Suggested split (to agree between the two developers): Thoriq leads content recovery, Chair communication and deployment; Ferel leads the layout refactor, header component and responsive QA. Both review each other's PRs.

## Phases and status

| Phase | Description | Status (2026-12-08) |
|---|---|---|
| 0 | Repository discovery and technical audit | Done, [ARCHITECTURE.md](../03-engineering/ARCHITECTURE.md) |
| 1 | Legacy content recovery and inventory | Partly done. 2025 code blocked by cPanel outage. [CONTENT_INVENTORY.md](CONTENT_INVENTORY.md) |
| 2 | UI/UX and responsive audit, references | Done, [RESPONSIVE_AUDIT.md](../02-design/RESPONSIVE_AUDIT.md), [DESIGN_SYSTEM.md](../02-design/DESIGN_SYSTEM.md) |
| 3 | General Chair approval gate | Package ready, [CHAIR_REVIEW_PACKAGE.md](CHAIR_REVIEW_PACKAGE.md). Waiting for review |
| 4 | Implement approved changes | Partly done: content updated to ICTS 2027 (confirmed facts only) and mobile header fixed. Redesign waits for phase 3 |
| 5 | Testing and QA | CI runs tests on PHP 8.0 and 8.2 for every PR. Full QA pass (issue #15) not started |

## Out of scope unless approved

New registration system, payment gateway, submission platform, participant dashboard, CMS.
