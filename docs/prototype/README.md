# ICTS 2027 interactive prototype (draft for Chair review)

Status: **Proposed**, not approved. Part of [RFC 0001](../rfc/0001-website-modernization.md).

Open `index.html` in a browser. It is one self contained file with no external requests. Tick "Show annotations" (bottom right) to see the 7 numbered design notes. Resize the window or use browser device mode to see 375, 768 and 1280 px layouts. Menu opens with touch, mouse or Enter, and closes with Escape.

**Figma:** not created yet. The tools available to the author could not create a Figma file. This HTML prototype carries the same flow and annotations. See "Figma" at the end.

Content rule: only confirmed facts are shown (name, 29 to 30 Sep 2027, Lombok, slogan, Chair, TPC, student committee). Everything else says "To be announced" or "Needs confirmation". Photos are placeholders until the Chair approves them.

## 1. User flow

```mermaid
flowchart TD
  A[Visitor arrives: search, email or ITS link] --> B[Home: dates, place, fee status]
  B --> C{Goal}
  C -->|Submit a paper| D[Call for Papers: format, rules]
  C -->|Attend| E[Registration: steps]
  C -->|Check credibility| F[Committee and leadership]
  D --> G[Handoff to EDAS - link pending]
  E --> G
  G --> H[EDAS: submission, registration, payment]
  F --> B
```

Primary persona goals (Proposed, not researched): senior academic checks credibility and deadlines, researcher submits a paper, student finds registration steps. Success: dates, place and next step are visible in under 10 seconds on a phone.

## 2. Screens

| Screen | Purpose | Status |
|---|---|---|
| Home | Hero, key facts, important dates, leadership, FAQ | Prototyped |
| Call for Papers | Format, similarity check, proceedings, submit | Prototyped, draft rules from 2023 |
| Committee | Chair, TPC, full list pending | Prototyped |
| Registration | Steps and EDAS handoff | Prototyped, EDAS link pending |
| Past editions, Venue, Keynotes, Partners | Package asks the Chair | Not prototyped |

## 3. Design annotations

1. One header on every page. 64 px mobile, 72 px desktop. Logo and content share one container.
2. Menu button below 1024 px (44 px target, `aria-expanded`, `aria-controls`). One row plus a call to action from 1024 px.
3. Key facts as label and value rows. Undecided items use a text badge.
4. Content comes from `config/conference.php` and one Blade partial per section.
5. Timeline is vertical on mobile and horizontal from 1024 px, same markup.
6. Committee card has a 1:1 photo with width and height set.
7. EDAS handoff button stays disabled until the 2027 link exists.

Tokens, type and motion rules are in [DESIGN_SYSTEM.md](../DESIGN_SYSTEM.md). The prototype uses its color tokens. It falls back to system fonts because Plus Jakarta Sans is not bundled here.

## 4. Verification run (2026-12-07)

Headless Chromium, 375, 768 and 1280 px: no horizontal overflow on all 4 screens, header height 64 px (375 and 768) and 72 px (1280), menu opens and closes with Escape. This does not replace a test on real phones, screen readers or a contrast check of every pair.

## 5. System design for the real build

```
Browser -> Host (Vercel interim, cPanel later) -> Laravel 13 app
                                  |-> routes/web.php -> view per page
                                  |-> resources/views/layouts/app.blade.php
                                  |-> components/ (header, footer, card, badge, timeline)
                                  |-> config/conference.php (single source of facts)
                                  |-> public/build (compiled Tailwind via Vite, self hosted font)
Registration, submission, payment -> EDAS (external, link only)
```

Logging: Laravel `daily` channel, `LOG_LEVEL=warning` in production. CI: existing `.github/workflows/ci.yml`. No database is needed for the current scope.

## 6. Frontend effort and reuse (relative sizes are estimates, not measured)

| Piece | Reuse | Size |
|---|---|---|
| Layout, head, skip link | All pages | S |
| Header with menu (about 30 lines plain JS, no new dependency) | All pages | S |
| Footer | All pages | S |
| Card, badge, key facts row | Home, CFP, Committee | S |
| Timeline | Home, possibly Program | S |
| Committee card and grid | Committee, Home | S |
| Program schedule table (2023 file has 1,061 lines) | Needs rework, wide table | M |
| Content entry and Chair approval loop | Not code, depends on Chair replies | M |

## Figma

To get a Figma file, one option is to import this page into Figma from its live URL once it is hosted (Figma offers a capture from a web page, which I have not verified for this setup). Another is to recreate the 4 screens by hand from this README. Tell us which you prefer.
