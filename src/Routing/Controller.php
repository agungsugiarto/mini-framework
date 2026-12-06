<?php

namespace Mini\Framework\Routing;

class Controller
{
    use ProvidesConvenienceMethods;

    /**
     * The middleware defined on the controller.
     */
    protected array $middleware = [];

    /**
     * Define a middleware on the controller.
     */
    public function middleware(string $middleware, array $options = []): void
    {
        $this->middleware[$middleware] = $options;
    }

    /**
     * Get the middleware for a given method.
     */
    public function getMiddlewareForMethod(string $method): array
    {
        $middleware = [];

        foreach ($this->middleware as $name => $options) {
            if (isset($options['only']) && ! in_array($method, (array) $options['only'])) {
                continue;
            }

            if (isset($options['except']) && in_array($method, (array) $options['except'])) {
                continue;
            }

            $middleware[] = $name;
        }

        return $middleware;
    }
}
