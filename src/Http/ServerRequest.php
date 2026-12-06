<?php

namespace Mini\Framework\Http;

use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Traits\Macroable;
use Laminas\Diactoros\ServerRequest as BaseServerRequest;
use Mini\Framework\Http\Concerns\InteractsWithContentTypes;
use Mini\Framework\Http\Concerns\InteractsWithFlashData;
use Mini\Framework\Http\Concerns\InteractsWithInput;

class ServerRequest extends BaseServerRequest
{
    use InteractsWithContentTypes;
    use InteractsWithFlashData;
    use InteractsWithInput;
    use Macroable;

    /**
     * The route resolver callback.
     */
    protected ?Closure $routeResolver = null;

    /**
     * Determine if the route name matches a given pattern.
     */
    public function routeIs(mixed ...$patterns): bool
    {
        if (! Arr::exists($route = $this->route()[1], 'as')) {
            return false;
        }

        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $route['as'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the route handling the request.
     *
     * @return array|string
     */
    public function route(?string $param = null, mixed $default = null): mixed
    {
        $route = ($this->getRouteResolver())();

        if (is_null($route) || is_null($param)) {
            return $route;
        }

        return Arr::get($route[2], $param, $default);
    }

    /**
     * Get the route resolver callback.
     */
    public function getRouteResolver(): Closure
    {
        return $this->routeResolver ?: function () {
            //
        };
    }

    /**
     * Set the route resolver callback.
     *
     * @return $this
     */
    public function setRouteResolver(Closure $callback): static
    {
        $this->routeResolver = $callback;

        return $this;
    }
}
