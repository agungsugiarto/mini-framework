<?php

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Laminas\Diactoros\ServerRequestFactory;
use Mini\Framework\Http\Middleware\Cors\CorsService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ContainerAttributesTest extends TestCase
{
    #[Test]
    public function it_resolves_cors_configuration_and_singleton_attributes(): void
    {
        $container = new Container;
        $container->instance('config', new Repository([
            'cors' => [
                'allowedOrigins' => ['https://allowed.example'],
            ],
        ]));

        $service = $container->make(CorsService::class);

        $this->assertSame($service, $container->make(CorsService::class));

        $request = (new ServerRequestFactory)
            ->createServerRequest('GET', 'https://api.example')
            ->withHeader('Origin', 'https://allowed.example');

        $this->assertTrue($service->isOriginAllowed($request));
    }

    #[Test]
    public function it_respects_nullable_class_defaults_when_calling(): void
    {
        $container = new Container;

        $value = $container->call(static fn (?DateTimeImmutable $date = null) => $date);

        $this->assertNull($value);
    }

    #[Test]
    public function it_respects_nullable_class_defaults_when_constructing(): void
    {
        $dependency = (new Container)->make(NullableDateDependency::class);

        $this->assertNull($dependency->date);
    }
}

class NullableDateDependency
{
    public function __construct(public ?DateTimeImmutable $date = null) {}
}
