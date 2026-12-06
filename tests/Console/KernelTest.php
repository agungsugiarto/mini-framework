<?php

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Console\Kernel as ConsoleKernelContract;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Mini\Framework\Application;
use Mini\Framework\Console\Kernel as ConsoleKernel;
use Mini\Framework\Exceptions\Handler as ExceptionHandler;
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
}
