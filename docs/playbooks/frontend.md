# Playbook: Frontend

Use for Blade views, Tailwind styling, navigation, responsive layout and accessibility. Not for routes or deployment.

## Know first
- Views: `public_html/conf/icts/resources/views/` (5 pages: `welcome`, `committee`, `guideline`, `registration`, `rundown`). The header is shared in `partials/nav.blade.php`; the rest of each page is still standalone (issue #12, shared layout, needs Chair approval).
- Tailwind comes from the Play CDN with an inline config in each page (issue #14 plans a build step). Fonts: Poppins (body) and Space Grotesk (headings), loaded from Google Fonts.
- Breakpoint rule used so far: phone sizes are unprefixed, desktop sizes use `lg:` (1024 px). Desktop layout must not change unless the change is approved.

## Steps
1. Branch from `staging`: `feature/<name>` or `fix/<name>`.
2. Change the smallest set of files. Reuse the existing colors (`primary #3D2874`, `secondary #E2FF56`).
3. Check at 375, 390, 768, 1024 and 1280 px: no sideways scroll, menu opens and closes, text readable.
4. Accessibility basics: real links and buttons, visible focus, alt text on every image, `aria-current` on the active page.
5. Add or update a test in `tests/Feature/PublicPagesTest.php` when you change markup that matters (for example, the header or a confirmed fact).
6. Attach before and after screenshots to the PR.

## Stop and ask
- Any new visual direction or new page (needs an RFC to the Chair).
- Any page text about the conference that is not "Confirmed 2027".
