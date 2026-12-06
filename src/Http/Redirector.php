<?php

namespace Mini\Framework\Http;

use Laminas\Diactoros\Response\RedirectResponse;
use Mini\Framework\Application;

class Redirector
{
    /**
     * The application instance.
     *
     * @var Application
     */
    public function __construct(protected readonly Application $app) {}

    /**
     * Create a new redirect response to the given path.
     *
     * @param  string  $path
     * @param  int  $status
     * @param  array  $headers
     * @param  bool  $secure
     * @return RedirectResponse
     */
    public function to(string $path, int $status = 302, array $headers = [], ?bool $secure = null): RedirectResponse
    {
        $path = $this->app->make('url')->to($path, [], $secure);

        return $this->createRedirect($path, $status, $headers);
    }

    /**
     * Create a new redirect response to a named route.
     *
     * @param  string  $route
     * @param  array  $parameters
     * @param  int  $status
     * @param  array  $headers
     * @return RedirectResponse
     */
    public function route(string $route, mixed $parameters = [], int $status = 302, array $headers = []): RedirectResponse
    {
        $path = $this->app->make('url')->route($route, $parameters);

        return $this->to($path, $status, $headers);
    }

    /**
     * Create a new redirect response.
     *
     * @param  string  $path
     * @param  int  $status
     * @param  array  $headers
     * @return RedirectResponse
     */
    protected function createRedirect(string $path, int $status, array $headers): RedirectResponse
    {
        $redirect = new RedirectResponse($path, $status, $headers);

        return $redirect;
    }
}
