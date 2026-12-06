# Lumen 11.x Synchronization

## Basis and scope

- Working branch: `sync/lumen-11x`, created from `3.x`.
- Shared ancestor: `b2f65f2b10d1d0607542e8e441bc2a0ba6af6996` (`Update tests.yml`, 2022-12-28), the common Lumen 9.x base of this fork and upstream.
- Upstream synchronized: `laravel/lumen-framework` `11.x` at `04236f16154b503fd409cd7c37a0bbdd47c2fac8`.
- Upstream 12.x was fetched for reference only; it was not merged.
- Synchronization commit: `8b25995` (`Sync upstream Lumen 11.x`).

## Upstream changes incorporated

- Updated the package baseline to PHP `^8.2`, Illuminate `^11.0`, Symfony `^7.0`, Composer Runtime API `^2.2`, Laravel Prompts, and PHPUnit 10. Added the upstream Illuminate auth and HTTP packages while retaining the Mini package's own requirements.
- Updated Diactoros from 2.x to 3.x and widened the PSR-7 message/factory constraints. Diactoros 2.x did not permit the current PHP 8.4 runtime; this allowed dependency resolution and the test suite to run without ignoring platform requirements.
- Adopted upstream `Application` fixes: environment predicates, alias collision protection, strict testing-environment comparison, and alias-cache reset on `flush`.
- Adopted the migrator injection change for the fresh-migration command and Symfony-to-Laravel console event forwarding.
- Adopted the nullable default for `UrlGenerator::formatScheme`, explicit nullable array parameter types in HTTP testing helpers, and current database settings for SQLite, MySQL/MariaDB, PostgreSQL, and SQL Server.
- Updated PHPUnit configuration, CI PHP matrix/deprecation checks, `.gitignore`, StyleCI version, issue templates, and Dependabot configuration.
- Added the upstream console event test, adapted to Mini namespaces and its test harness. Updated the queue-batch command name assertion for Illuminate 11.
- `MakesHttpRequests` already had the corresponding nullable parameter types in the fork, so there was no additional file change.

## Changes adjusted or not taken verbatim

- Kept the Mini package name, autoload namespace, FastRoute, PSR-7/PSR-15 interfaces, Pipeline middleware bridge, Laminas request/response implementation, and Spatie error reporting dependencies. These are Mini architecture, not Lumen defaults.
- Kept the Composer branch alias at `3.x-dev`; the `11.x-dev` alias belongs to upstream Lumen, not this Mini release line.
- Kept `Application::version()` and the Artisan application name specific to Mini. The upstream Lumen version string and Laravel request construction were not copied.
- Adapted the upstream console event forwarding to Mini's `Application`, exception handler, and `ServerRequestFactory`, rather than the Lumen/Symfony request classes.
- The upstream `ResponseFactoryTest` change was not restored: Mini removed that Laravel response factory in favor of PSR-7 responses.
- Applied upstream removal of `.github/SECURITY.md`; its policy described Lumen-specific reporting rather than this fork's support channel. No new Mini-specific reporting policy was invented.

## Mini customizations retained

- `Application` remains both an Illuminate Container and a PSR-15 request handler.
- Requests/responses remain PSR-7; routing continues through FastRoute; PSR-15 route middleware continues through the Laravel Pipeline adapter.
- Mini's route syntax, middleware instances, CORS/session middleware, exception handling, validation integration, helpers, and test utilities remain in place.

## Validation at synchronization

- Baseline on PHP 8.4.25: 110 tests, 300 assertions passed. The old Diactoros constraint required Composer's `--ignore-platform-req=php+` workaround; Illuminate 9 emitted two PHP deprecation warnings.
- After synchronization on PHP 8.4.25: 111 tests, 300 assertions passed with deprecations treated as failures; no platform override was needed.
- `composer validate --no-check-publish` passed.
- The `agungsugiarto/mini-application` 3.x test suite passed (1 test, 1 assertion). HTTP smoke checks passed for application boot/root routing (200), PSR-15 middleware (200), a temporary throttle middleware (200 then 429), and exception handling (500). The sample application itself does not define a built-in throttle middleware.
- Pint still reports pre-existing style differences in existing files (18 files after formatting the touched Console files; 19 before synchronization). No PHPStan/Psalm configuration or static-analysis script is present, so static analysis could not be run.
