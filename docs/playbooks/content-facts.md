# Playbook: Content facts check

Use whenever page text, dates, fees, names or links about ICTS 2027 are written or changed.

## Source of truth
[CONTENT_INVENTORY.md](../01-project/CONTENT_INVENTORY.md). Only rows marked **Confirmed 2027** may appear on the site.

Confirmed on 2026-12-07: event name, 29 to 30 September 2027, Lombok, Indonesia, slogan "Empowering the Future through Intelligent and Connected Technologies", General Chair Dr. Kelly Rossa Sungkono, S.Kom., M.Kom., TPC Nurul Fajrin Ariyani, S.Kom., M.Sc., student committee Ibrahim Ferel and Kemas Muhammad Athariq. Pending: fees, important dates, venue, speakers, scientific committee (incomplete), EDAS 2027 link.

## Steps
1. Find the fact in the inventory. If it is not Confirmed 2027, show "To be announced".
2. When the Chair confirms something new, first update the inventory row (value, who confirmed, date), then the page, in the same PR.
3. Add or update the test in `PublicPagesTest.php` so the fact (or the absence of old facts) is checked.
4. Write in the PR which facts changed and who confirmed them.

## Never
- Guess, round, or copy a past edition's value as if it were 2027.
