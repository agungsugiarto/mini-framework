# Changelog

## 4.0.0

### Added

- Laravel 13 command and container attributes for framework command metadata,
  CORS service configuration, and singleton lifecycle.
- Cached PHP attributes for controller route groups, GET/POST routes, and
  PSR-15 middleware.
- PHP 8.3 and Illuminate 13 support.

### Changed

- Require PHP `^8.3`, Illuminate `^13.0`, Symfony `^7.4|^8.0`, and PHPUnit 12.
- Default session serialization to JSON and update generated cache/session
  prefixes to Laravel 13 conventions.
- Disable cache object unserialization by default; applications must explicitly
  allowlist cached classes when needed.
- Update PHPUnit tests to use native test attributes.
- Add native types to core HTTP, routing, and validation helper APIs.

### Removed

- The obsolete container binding for `Illuminate\Database\Eloquent\Factory`.

See [UPGRADE.md](./UPGRADE.md) for migration guidance and compatibility notes.
