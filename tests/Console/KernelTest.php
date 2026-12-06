<?php

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Console\Kernel as ConsoleKernelContract;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Laminas\Diactoros\ServerRequestFactory;
use Mini\Framework\Application;
use Mini\Framework\Console\Commands\KeyGenerateCommand;
use Mini\Framework\Console\Kernel as ConsoleKernel;
use Mini\Framework\Exceptions\Handler as ExceptionHandler;
use Mini\Framework\Http\Middleware\Cors\CorsService;
use Mini\Framework\Testing\TestCase;

class KernelTest extends TestCase
{
    /**
     * Creates the application.
     *
     * Needs to be implemented by subclasses.
     *
     * @return Application
     */
    public function createApplication()
    {
        $app = new Application;

        $app->configure('app');

        $app->singleton(ExceptionHandlerContract::class, fn () => new ExceptionHandler);
        $app->singleton(ConsoleKernelContract::class, function () use ($app) {
            return tap(new ConsoleKernel($app), function ($kernel) {
                $kernel->rerouteSymfonyCommandEvents();
            });
        });

        return $app;
    }

    public function test_it_can_reroute_to_symfony_event()
    {
        $this->expectsEvents([CommandStarting::class, CommandFinished::class]);

        $this->artisan('cache:forget', ['key' => 'lumen']);
    }

    public function test_key_generate_command_uses_native_attributes()
    {
        $command = new KeyGenerateCommand;

        $this->assertSame('key:generate', $command->getName());
        $this->assertSame('Set the application key', $command->getDescription());
    }

    public function test_cors_service_uses_container_attributes()
    {
        $this->app->configure('cors');
        $this->app->make('config')->set('cors', [
            'allowedOrigins' => ['https://allowed.example'],
        ]);

        $service = $this->app->make(CorsService::class);
        $request = (new ServerRequestFactory)
            ->createServerRequest('GET', 'https://api.example')
            ->withHeader('Origin', 'https://allowed.example');

        $this->assertTrue($service->isOriginAllowed($request));
        $this->assertSame($service, $this->app->make(CorsService::class));
    }
}
