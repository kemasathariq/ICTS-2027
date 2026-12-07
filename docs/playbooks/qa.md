# Playbook: QA

Use before calling any change done.

## Checklist
1. `php vendor/bin/phpunit` passes. Write the exact count in the PR (for example "20 tests, 71 assertions").
2. CI is green on the PR (hygiene, PHP 8.0 tests, PHP 8.2 tests).
3. Open the PR's Vercel preview link. Check every changed page at phone (375 px), tablet (768 px) and desktop (1280 px): no sideways scroll, menu works, images load.
4. Search the diff for outdated strings: `2023`, `icts2023`, old dates, old fees.
5. Links to EDAS and other external sites open the right page.
6. Accessibility: keyboard can reach every link, focus is visible, images have alt text.
7. After merging into `staging`, open https://icts-2027-staging.vercel.app once more before sending it to the Chair.

## Rules
- If a check was not run, say so in the PR. Never mark done on partial checks.
