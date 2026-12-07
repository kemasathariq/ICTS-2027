# RFC 0001: ICTS 2027 website modernization

- Status: **Proposed** (needs a decision from the General Chair, nothing is approved)
- Date: 2026-12-07
- Authors: Thoriq, Ferel (web team)
- Decider: General Chair, Dr. Kelly Rossa Sungkono
- Evidence: [ARCHITECTURE.md](../ARCHITECTURE.md), [RESPONSIVE_AUDIT.md](../RESPONSIVE_AUDIT.md), [DESIGN_SYSTEM.md](../DESIGN_SYSTEM.md), [CHAIR_REVIEW_PACKAGE.md](../CHAIR_REVIEW_PACKAGE.md)
- Prototype: [docs/prototype](../prototype/README.md)

Labels: **[FACT]** verified in the audit, **[PROPOSAL]** our recommendation, **[OPEN]** unknown.

## 1. Problem

- [FACT] The repo is still the ICTS 2023 site: 5 Blade pages, 2,394 lines in total (337 + 317 + 381 + 298 + 1,061), head, header and footer copied into every file.
- [FACT] No page has a viewport meta tag and there is no mobile menu. On phones the sticky header covers 20 to 29 % of the screen, on tablets 50 to 51 %. The committee page scrolls sideways.
- [FACT] Laravel 9 security fixes ended 6 Feb 2024 and PHP 8.0 reached end of life 26 Nov 2023. `composer audit --locked` reported 86 advisories. `composer.lock` cannot install on PHP 8.3 or newer.
- [FACT] Tailwind runs from its Play CDN, which Tailwind documents as development only.
- [FACT] No tests, CI or deploy pipeline. The live site returned HTTP 504 on 7 Dec 2026, so we cannot confirm what is online.

Goal: a credible, accessible, supported site for the 29 to 30 Sep 2027 conference, with every fact stored once. Non-goals: new features such as a custom registration system (EDAS keeps handling registration), and publishing any unconfirmed fee or date.

## 2. Options

| | A. Patch in place | B. Rebuild on Laravel 13 (recommended) | C. Static site (for example Astro) |
|---|---|---|---|
| What changes | Add viewport tag and menu to the 5 files, keep Laravel 9 | New layout and components, compiled Tailwind, Laravel 13, same routes | New static project, Laravel retired |
| Supported stack at the event | No (Laravel 9, PHP 8.0 end of life) | Yes. Laravel 13 security fixes until 17 Mar 2028, PHP 8.3 to 8.5 | Yes, depends on the framework chosen |
| Fixes root causes (duplication, CDN, a11y) | Partly, 5 copies remain | Yes | Yes |
| Hosting fit | cPanel PHP 8.0 only | cPanel if PHP 8.3 or newer exists, **[OPEN]** | Any static host: Vercel now, cPanel later by copying files |
| Migration cost (relative size, an estimate, not measured) | S | M | M to L (new toolchain for the team) |
| Main risk | Security review failure, patching a dead stack | cPanel PHP version, Laravel on Vercel unverified | Team skills, nothing for future backend needs |
| Rollback | Revert commit | Keep 2023 code on tag `legacy-2023`, redeploy previous release | Same, plus keep old site folder |

## 3. Recommendation

- [PROPOSAL] **Option B**, because it keeps the team's existing Laravel knowledge, fixes the audited root causes, and stays inside support through the event. This is our opinion.
- [PROPOSAL] **Decision gate:** confirm the PHP version the ICTS cPanel can run. If it cannot run PHP 8.3 or newer by an agreed date, switch to Option C, because the content has no database use today.
- [PROPOSAL] The design direction is the one in `DESIGN_SYSTEM.md` and the prototype: light layout, dark purple header and footer, teal buttons, no countdown or heavy animation.

## 4. Migration plan and cost

1. Create the shared layout, header, footer and `config/conference.php` (one place for name, dates, chair, contact). Fixes the viewport and duplication findings.
2. Compile Tailwind with the existing Vite setup, self host Plus Jakarta Sans, add `lang`, alt text, focus styles.
3. Move content page by page, marking unconfirmed items "To be announced".
4. Upgrade 9 to 13 in steps (the Laravel upgrade guides one major version at a time), CI green on each step.
5. Set `APP_DEBUG=false`, `LOG_LEVEL=warning`, daily log rotation, deploy to the interim host, then cPanel.

Each step is a separate PR with CI checks and an entry in `docs/DEVELOPMENT_LOG.md`.

## 5. Rollback plan

- Tag the current `main` as `legacy-2023` before any change.
- Every step ships as its own PR, so one step can be reverted without losing the others.
- Deploys keep the previous release available, so we can switch back in minutes. The exact mechanism depends on the host and is documented in `DEPLOYMENT.md` once the host is confirmed.
- No data migration exists (no database use), so rollback loses no data.

## 6. Decisions requested from the Chair

1. Approve Option B in principle, with the PHP gate and fallback to Option C.
2. Approve the visual direction and the prototype structure.
3. Provide the official ICTS 2027 logo and colors, if they exist.
4. Confirm the missing items listed in section 8 of the review package.

## 7. Open items

- [OPEN] PHP version on the ICTS cPanel, and whether production can be reached (server down).
- [OPEN] Whether Laravel runs well on Vercel for the interim site. Not verified.
- [OPEN] Edition number, fees, dates, venue, committee list.
