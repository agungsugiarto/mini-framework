<?php

namespace Mini\Framework\Providers;

use Illuminate\Support\ServiceProvider;
use Mini\Framework\Http\Middleware\Cors\CorsService;

class CorsServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function register()
    {
        $this->app->alias(CorsService::class, 'cors');
    }
}
