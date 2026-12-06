<?php

namespace Tests\Routing\Attributes;

use Mini\Framework\Application;
use Mini\Framework\Http\ServerRequestFactory;
use Mini\Framework\Routing\Attributes\Get;
use Mini\Framework\Routing\Attributes\Group;
use Mini\Framework\Routing\Attributes\Middleware;
use Mini\Framework\Routing\Attributes\Post;
use Mini\Framework\Routing\Attributes\Route;
use Mini\Framework\Routing\Controller;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Tests\Support\RestoresGlobalHandlers;

class RoutingAttributesTest extends TestCase
{
    use RestoresGlobalHandlers;

    #[\Override]
    protected function setUp(): void
    {
        $this->captureGlobalHandlers();
        AttributeMiddlewareLog::$seen = [];
    }

    #[\Override]
    protected function tearDown(): void
    {
        $this->restoreGlobalHandlers();
    }

    #[Test]
    public function it_registers_grouped_routes_and_runs_controller_middleware(): void
    {
        $app = new Application;
        $app->router->registerController(AttributeController::class);

        $routes = $app->router->getRoutes();

        $this->assertArrayHasKey('GET/v1/users', $routes);
        $this->assertArrayHasKey('POST/v1/users', $routes);
        $this->assertArrayHasKey('PUT/v1/users/{id}', $routes);
        $this->assertSame('/v1/users', $app->router->namedRoutes['api.users.index']);
        $this->assertSame(
            [
                AttributeGroupMiddleware::class,
                AttributeClassMiddleware::class,
                AttributeMethodMiddleware::class,
                AttributeRouteMiddleware::class,
            ],
            $routes['GET/v1/users']['action']['middleware']
        );

        $response = $app->handle((new ServerRequestFactory)->createServerRequest('GET', '/v1/users'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('users', $response->getBody()->getContents());
        $this->assertSame(
            [
                AttributeGroupMiddleware::class,
                AttributeClassMiddleware::class,
                AttributeMethodMiddleware::class,
                AttributeRouteMiddleware::class,
            ],
            AttributeMiddlewareLog::$seen
        );
    }

    #[Test]
    public function it_rejects_nonexistent_controller_classes(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Application)->router->registerController('MissingAttributeController');
    }

    #[Test]
    public function it_rejects_non_public_attributed_methods(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Application)->router->registerController(InvalidAttributeController::class);
    }

    #[Test]
    public function it_rejects_route_attributes_without_methods(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Application)->router->registerController(InvalidMethodsAttributeController::class);
    }
}

#[Group(prefix: 'v1', as: 'api', middleware: [AttributeGroupMiddleware::class])]
#[Middleware(AttributeClassMiddleware::class)]
class AttributeController extends Controller
{
    #[Get('/users', name: 'users.index', middleware: [AttributeRouteMiddleware::class])]
    #[Middleware(AttributeMethodMiddleware::class)]
    public function index(): string
    {
        return 'users';
    }

    #[Post('/users', name: 'users.store')]
    public function store(): string
    {
        return 'stored';
    }

    #[Route('/users/{id}', methods: ['PUT', 'PATCH'], name: 'users.update')]
    public function update(string $id): string
    {
        return $id;
    }
}

class InvalidAttributeController
{
    #[Get('/private')]
    protected function hidden(): void {}
}

class InvalidMethodsAttributeController
{
    #[Route('/missing-methods', methods: [])]
    public function index(): void {}
}

class AttributeMiddlewareLog
{
    public static array $seen = [];
}

abstract class AttributeTestMiddleware implements MiddlewareInterface
{
    #[\Override]
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        AttributeMiddlewareLog::$seen[] = static::class;

        return $handler->handle($request);
    }
}

class AttributeGroupMiddleware extends AttributeTestMiddleware {}

class AttributeClassMiddleware extends AttributeTestMiddleware {}

class AttributeMethodMiddleware extends AttributeTestMiddleware {}

class AttributeRouteMiddleware extends AttributeTestMiddleware {}
