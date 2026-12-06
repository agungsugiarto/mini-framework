# Upgrading to Mini Framework 4.x

Mini Framework 4.x upgrades its Illuminate components from 11.x to 13.x. It
requires PHP 8.3 or newer and Symfony 7.4 or 8.0 components. The PSR-7/PSR-15
HTTP architecture and FastRoute-based router remain unchanged.

## From 3.x

1. Upgrade to PHP 8.3 or newer and update the application to use
   `agungsugiarto/mini-framework:^4.0`.
2. Update Composer dependencies and review the resolved package constraints:
   `composer update`.
3. Clear any cached configuration and application cache after deployment.
4. Review the following behavior changes before deploying:

### Sessions

Session data now uses JSON serialization by default. Existing PHP-serialized
sessions are not readable with this setting, and PHP objects are not supported
in JSON session data. Users may need to authenticate again after deployment.
To preserve active legacy sessions for a transition, set
`SESSION_SERIALIZATION=php`; migrate away from object-valued session data before
switching back to JSON.

The generated default session cookie name now uses a hyphenated suffix. Set
`SESSION_COOKIE` to the previous cookie name if clients must keep using existing
sessions across the upgrade.

### Cache

Cache unserialization is disabled by default through
`cache.serializable_classes`. If the application stores objects in cache,
replace them with scalar/array payloads or explicitly allowlist the required
classes. Existing serialized objects may no longer be restored.

The generated cache prefix now uses a hyphenated suffix. Set `CACHE_PREFIX` to
the previous prefix if existing cache entries must remain accessible.

### Illuminate 12 and 13 behavior

- The container now respects nullable class defaults during constructor and
  method-call dependency resolution. Optional nullable class dependencies may
  resolve to `null` instead of being instantiated automatically.
- Carbon 2 support was removed by Laravel 12; use Carbon 3.
- The legacy `Illuminate\Database\Eloquent\Factory` container binding is no
  longer provided. Migrate to class-based model factories.
- Core HTTP input, URL, redirect, and validation helpers now declare native
  parameter and return types. Custom subclasses overriding these methods must
  use compatible signatures. The protected exception-handler `$dontReport`
  property remains untyped to preserve existing application overrides.
- Review the Laravel 13 upgrade guide for application-level changes involving
  custom queue drivers, cache stores, database grammars, or other Illuminate
  contracts implemented by the application.

The framework's console commands can use Laravel 13 command attributes. Existing
`$signature` and `$description` properties remain supported for application
commands.

### Attribute-based routes

Controller routes may be registered with `registerController()`. `Group` sets
the route prefix, name prefix, namespace, and shared middleware; `Route`, `Get`,
and `Post` declare routes on controller methods. `Middleware` can be applied to
the controller or an individual method, and these PSR-15 middleware use the
existing middleware pipeline.

```php
use Mini\Framework\Routing\Attributes\Get;
use Mini\Framework\Routing\Attributes\Group;
use Mini\Framework\Routing\Attributes\Middleware;
use Mini\Framework\Routing\Controller;

#[Group(prefix: 'api', as: 'api')]
#[Middleware(ApiAuthenticationMiddleware::class)]
class UsersController extends Controller
{
    #[Get('/users', name: 'users.index')]
    public function index(): array
    {
        return ['users' => []];
    }
}

$app->router->registerController(UsersController::class);
```

Attribute metadata is cached per controller class for the lifetime of the
process. Existing explicit router registration remains supported.

## Official upgrade references

- [Laravel 11 to 12 upgrade guide](https://laravel.com/docs/12.x/upgrade)
- [Laravel 12 to 13 upgrade guide](https://laravel.com/docs/13.x/upgrade)
