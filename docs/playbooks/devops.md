# Playbook: DevOps

Use for CI, environments, Vercel and cPanel.

## Know first
- Environments and links: [README.md](../../README.md#environments). Details: [DEPLOYMENT.md](../04-operations/DEPLOYMENT.md).
- Vercel project `icts-2027`, Root Directory `public_html/conf/icts`, config in `vercel.json` (legacy `builds`: `vercel-php@0.6.2` for `api/index.php`, `@vercel/static` for `public/**`). Vercel Authentication is off, so every link is public.
- Production domain https://icts-2027.vercel.app follows `main`. https://icts-2027-staging.vercel.app follows `staging`. Each PR gets its own preview link.
- A branch created before `vercel.json` existed fails its Vercel build with `STATIC_BUILD_NO_OUT_DIR`. Fix: merge `staging` (or `main`) into the branch.
- cPanel (`elib.its.ac.id/conf/icts/`) is down since 2026-12-07; no access yet (issue #7).
- GitHub branch rules are not available on this private repo's plan, so "no force push" and "PR review" are team agreements.

## Steps
1. CI (`.github/workflows/ci.yml`) must pass on PHP 8.0 and 8.2 before merging.
2. Environment variables live only in Vercel (Settings, Environment Variables). Never commit them. `APP_KEY` is marked sensitive.
3. To check a deployment: Vercel dashboard, Deployments, open the build log.
4. Rollback: Vercel dashboard, Deployments, pick the last good production deployment, Instant Rollback. Then fix forward with a PR.

## Stop and ask
- Any change to domains, environment variables, protection settings or DNS.
