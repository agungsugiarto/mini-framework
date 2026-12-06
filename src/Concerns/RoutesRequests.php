<?php

namespace Mini\Framework\Concerns;

use ArrayObject;
use Closure;
use FastRoute\Dispatcher;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use JsonSerializable;
use Laminas\Diactoros\Response\EmptyResponse;
use Laminas\Diactoros\Response\JsonResponse;
use Laminas\Diactoros\ResponseFactory;
use Laminas\Diactoros\StreamFactory;
use Laminas\HttpHandlerRunner\Emitter\SapiEmitter;
use Mini\Framework\Exceptions\HttpResponseException;
use Mini\Framework\Exceptions\MethodNotAllowedHttpException;
use Mini\Framework\Exceptions\NotFoundHttpException;
use Mini\Framework\Http\Middleware\MiddlewareTransformer;
use Mini\Framework\Http\ServerRequest;
use Mini\Framework\Http\ServerRequestFactory;
use Mini\Framework\Routing\Controller;
use Mini\Framework\Routing\Pipeline;
use Mini\Framework\Routing\RoutingClosure;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use RuntimeException;
use stdClass;
use Throwable;

trait RoutesRequests
{
    /**
     * All of the global middleware for the application.
     *
     * @var array
     */
    protected array $middleware = [];

    /**
     * All of the route specific middleware short-hands.
     *
     * @var array
     */
    protected array $routeMiddleware = [];

    /**
     * The current route being dispatched.
     *
     * @var array
     */
    protected ?array $currentRoute = null;

    /**
     * The FastRoute dispatcher.
     *
     * @var Dispatcher
     */
    protected ?Dispatcher $dispatcher = null;

    /**
     * The middleware transformer instance.
     *
     * @var MiddlewareTransformer
     */
    protected ?MiddlewareTransformer $middlewareTransformer = null;

    /**
     * Add new middleware to the application.
     *
     * @param  Closure|array  $middleware
     * @return $this
     */
    public function middleware(mixed $middleware): static
    {
        if (! is_array($middleware)) {
            $middleware = [$middleware];
        }

        $this->middleware = array_unique(array_merge($this->middleware, $middleware));

        return $this;
    }

    /**
     * Define the route middleware for the application.
     *
     * @return $this
     */
    public function routeMiddleware(array $middleware): static
    {
        $this->routeMiddleware = array_merge($this->routeMiddleware, $middleware);

        return $this;
    }

    /**
     * Run the application and send the response.
     *
     * @return void
     */
    public function run(?ServerRequestInterface $request = null): void
    {
        $request ??= ServerRequestFactory::fromGlobals();

        (new SapiEmitter)->emit($response = $this->handle($request));

        if (count($this->middleware) > 0) {
            $this->callTerminableMiddleware($response);
        }

        $this->app->terminate();
    }

    /**
     * Call the terminable middleware.
     *
     * @param  mixed  $response
     * @return void
     */
    protected function callTerminableMiddleware(mixed $response): void
    {
        if ($this->shouldSkipMiddleware()) {
            return;
        }

        $response = $this->prepareResponse($response);

        foreach ($this->middleware as $middleware) {
            if (! is_string($middleware)) {
                continue;
            }

            $instance = $this->getMiddlewareTransformer()->resolveMiddleware($middleware);

            if (method_exists($instance, 'terminate')) {
                $instance->terminate($this->make('request'), $response);
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        [$method, $pathInfo] = $this->parseIncomingRequest($request);

        try {
            $this->boot();

            return $this->sendThroughPipeline($this->middleware, function (ServerRequestInterface $request) use ($method, $pathInfo) {
                $this->instance(RequestInterface::class, $request);
                $this->instance(ServerRequestInterface::class, $request);
                $this->instance(ServerRequest::class, $request);

                if (isset($this->router->getRoutes()[$method.$pathInfo])) {
                    return $this->handleFoundRoute([true, $this->router->getRoutes()[$method.$pathInfo]['action'], []]);
                }

                return $this->handleDispatcherResponse(
                    $this->createDispatcher()->dispatch($method, $pathInfo)
                );
            });
        } catch (Throwable $e) {
            return $this->prepareResponse($this->sendExceptionToHandler($e));
        }
    }

    /**
     * Parse the incoming request and return the method and path info.
     *
     * @return array
     */
    protected function parseIncomingRequest(ServerRequestInterface $request): array
    {
        $this->instance(RequestInterface::class, $request);
        $this->instance(ServerRequestInterface::class, $request);
        $this->instance(ServerRequest::class, $request);

        return [$request->getMethod(), '/'.trim($request->getUri()->getPath(), '/')];
    }

    /**
     * Create a FastRoute dispatcher instance for the application.
     *
     * @return Dispatcher
     */
    protected function createDispatcher(): Dispatcher
    {
        return $this->dispatcher ?: \FastRoute\simpleDispatcher(function ($r) {
            foreach ($this->router->getRoutes() as $route) {
                $r->addRoute($route['method'], $route['uri'], $route['action']);
            }
        });
    }

    /**
     * Set the FastRoute dispatcher instance.
     *
     * @return void
     */
    public function setDispatcher(Dispatcher $dispatcher): void
    {
        $this->dispatcher = $dispatcher;
    }

    /**
     * Handle the response from the FastRoute dispatcher.
     *
     * @param  array  $routeInfo
     * @return mixed
     */
    protected function handleDispatcherResponse(array $routeInfo): mixed
    {
        return match ($routeInfo[0]) {
            Dispatcher::NOT_FOUND => throw new NotFoundHttpException,
            Dispatcher::METHOD_NOT_ALLOWED => throw new MethodNotAllowedHttpException($routeInfo[1]),
            Dispatcher::FOUND => $this->handleFoundRoute($routeInfo),
            default => null,
        };
    }

    /**
     * Handle a route found by the dispatcher.
     *
     * @param  array  $routeInfo
     * @return mixed
     */
    protected function handleFoundRoute(array $routeInfo): mixed
    {
        $this->currentRoute = $routeInfo;

        $this['request']->setRouteResolver(function () {
            return $this->currentRoute;
        });

        $this['request']->withAttribute('route', $this->currentRoute);

        $action = $routeInfo[1];

        // Pipe through route middleware...
        if (isset($action['middleware'])) {
            $middleware = $this->gatherMiddlewareClassNames($action['middleware']);

            return $this->prepareResponse($this->sendThroughPipeline($middleware, function () {
                return $this->callActionOnArrayBasedRoute($this['request']->route());
            }));
        }

        return $this->prepareResponse(
            $this->callActionOnArrayBasedRoute($routeInfo)
        );
    }

    /**
     * Call the Closure or invokable on the array based route.
     *
     * @param  array  $routeInfo
     * @return mixed
     */
    protected function callActionOnArrayBasedRoute(array $routeInfo): mixed
    {
        $action = $routeInfo[1];

        if (isset($action['uses'])) {
            return $this->prepareResponse($this->callControllerAction($routeInfo));
        }

        foreach ($action as $value) {
            if ($value instanceof Closure) {
                $callable = $value->bindTo(new RoutingClosure);
                break;
            }

            if (is_object($value) && is_callable($value)) {
                $callable = $value;
                break;
            }
        }

        if (! isset($callable)) {
            throw new RuntimeException('Unable to resolve route handler.');
        }

        try {
            return $this->prepareResponse($this->call($callable, $routeInfo[2]));
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        }
    }

    /**
     * Call a controller based route.
     *
     * @param  array  $routeInfo
     * @return mixed
     */
    protected function callControllerAction(array $routeInfo): mixed
    {
        $uses = $routeInfo[1]['uses'];

        if (is_array($uses) && count($uses) === 2) {
            [$controller, $method] = $uses;
        } else {
            if (is_string($uses) && ! Str::contains($uses, '@')) {
                $uses .= '@__invoke';
            }

            [$controller, $method] = explode('@', $uses);
        }

        if (! method_exists($instance = $this->make($controller), $method)) {
            throw new NotFoundHttpException;
        }

        if ($instance instanceof Controller) {
            return $this->callController($instance, $method, $routeInfo);
        } else {
            return $this->callControllerCallable(
                [$instance, $method],
                $routeInfo[2]
            );
        }
    }

    /**
     * Send the request through a controller.
     *
     * @param  mixed  $instance
     * @param  string  $method
     * @param  array  $routeInfo
     * @return mixed
     */
    protected function callController(mixed $instance, string $method, array $routeInfo): mixed
    {
        $middleware = $instance->getMiddlewareForMethod($method);

        if (count($middleware) > 0) {
            return $this->callControllerWithMiddleware(
                $instance,
                $method,
                $routeInfo,
                $middleware
            );
        } else {
            return $this->callControllerCallable(
                [$instance, $method],
                $routeInfo[2]
            );
        }
    }

    /**
     * Send the request through a set of controller middleware.
     *
     * @param  mixed  $instance
     * @param  string  $method
     * @param  array  $routeInfo
     * @param  array  $middleware
     * @return mixed
     */
    protected function callControllerWithMiddleware(mixed $instance, string $method, array $routeInfo, array $middleware): mixed
    {
        $middleware = $this->gatherMiddlewareClassNames($middleware);

        return $this->sendThroughPipeline($middleware, function () use ($instance, $method, $routeInfo) {
            return $this->callControllerCallable([$instance, $method], $routeInfo[2]);
        });
    }

    /**
     * Call a controller callable and return the response.
     *
     * @return ResponseInterface
     */
    protected function callControllerCallable(callable $callable, array $parameters = []): ResponseInterface
    {
        try {
            return $this->prepareResponse(
                $this->call($callable, $parameters)
            );
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        }
    }

    /**
     * Gather the full class names for the middleware short-cut string.
     *
     * @param  string|array  $middleware
     * @return array
     */
    protected function gatherMiddlewareClassNames(array|string $middleware): array
    {
        $middleware = is_string($middleware) ? explode('|', $middleware) : (array) $middleware;

        return array_map(function ($name) {
            if ($name instanceof MiddlewareInterface) {
                return $name;
            }

            [$name, $parameters] = array_pad(explode(':', $name, 2), 2, null);

            return Arr::get($this->routeMiddleware, $name, $name).($parameters ? ':'.$parameters : '');
        }, $middleware);
    }

    /**
     * Send the request through the pipeline with the given callback.
     *
     * @return ResponseInterface
     */
    protected function sendThroughPipeline(array $middleware, Closure $then): mixed
    {
        if (count($middleware) > 0 && ! $this->shouldSkipMiddleware()) {
            $request = $this->make('request');

            $transformedMiddleware = $this->getMiddlewareTransformer()->transform($middleware);

            return (new Pipeline($this))
                ->send($request)
                ->through($transformedMiddleware)
                ->then(fn (ServerRequestInterface $request): ResponseInterface => $then($request));
        }

        return $then($this->make('request'));
    }

    /**
     * Prepare the response for sending.
     *
     * @param  mixed|ResponseInterface  $response
     * @return ResponseInterface
     */
    public function prepareResponse(mixed $response): ResponseInterface
    {
        if ($response instanceof ResponseInterface) {
            return $response;
        }

        if ($response instanceof Responsable) {
            return $this->prepareResponse($response->toResponse($this->make('request')));
        }

        if ($response instanceof Model) {
            return new JsonResponse($response, 201);
        }

        if ($response instanceof Stringable) {
            return (new ResponseFactory)->createResponse()
                ->withBody((new StreamFactory)->createStream((string) $response));
        }

        if (
            $response instanceof Arrayable
            || $response instanceof Jsonable
            || $response instanceof ArrayObject
            || $response instanceof JsonSerializable
            || $response instanceof stdClass
            || is_array($response)
        ) {
            return new JsonResponse($response);
        }

        if (empty($response)) {
            return new EmptyResponse;
        }

        return (new ResponseFactory)->createResponse()
            ->withBody((new StreamFactory)->createStream((string) $response));
    }

    /**
     * Determines whether middleware should be skipped during request.
     *
     * @return bool
     */
    protected function shouldSkipMiddleware(): bool
    {
        return $this->bound('middleware.disable') && $this->make('middleware.disable') === true;
    }

    /**
     * Get the middleware transformer instance.
     *
     * @return MiddlewareTransformer
     */
    protected function getMiddlewareTransformer(): MiddlewareTransformer
    {
        if (! $this->middlewareTransformer) {
            $this->middlewareTransformer = new MiddlewareTransformer($this);
        }

        return $this->middlewareTransformer;
    }
}
