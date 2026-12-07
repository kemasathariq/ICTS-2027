# Playbook: Backend

Use for Laravel and PHP work: routes, configuration, tests, dependencies and version upgrades.

## Know first
- Laravel 9.52.5. Production cPanel runs PHP 8.0 (ea-php80); Vercel runs PHP 8.2 (`vercel-php@0.6.2`). The lock file does not install on PHP 8.3+ (`nette/schema`).
- Routes are closures in `routes/web.php` returning views. No controllers, no database.
- Registration, submission and payment stay on EDAS. Do not rebuild them.

## Steps
1. Branch from `staging`.
2. Keep code compatible with PHP 8.0 and 8.2 until the upgrade (issue #16) is approved.
3. Every route has a feature test. Run `php vendor/bin/phpunit` and report the exact counts.
4. Dependency updates: Dependabot opens PRs. Merge minor and patch updates after CI passes. Major versions (for example Guzzle 7 to 8, Laravel 9 to 13) wait for a planned upgrade.
5. New forms or data collection: validation, CSRF, rate limiting and a stated retention rule, and ask first (participant data is personal data).

## Stop and ask
- Any change to the PHP version on cPanel or Vercel.
- Any new data collection or external service.
