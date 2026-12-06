<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Illuminate\Support\Facades\Artisan;
use Spatie\Ignition\Contracts\RunnableSolution;

class GenerateAppKeySolution implements RunnableSolution
{
    #[\Override]
    public function getSolutionTitle(): string
    {
        return 'Your app key is missing';
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [
            'Laravel installation' => 'https://laravel.com/docs/master/installation#configuration',
        ];
    }

    #[\Override]
    public function getSolutionActionDescription(): string
    {
        return 'Generate your application encryption key using `php artisan key:generate`.';
    }

    #[\Override]
    public function getRunButtonText(): string
    {
        return 'Generate app key';
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return '';
    }

    #[\Override]
    public function getRunParameters(): array
    {
        return [];
    }

    #[\Override]
    public function run(array $parameters = []): void
    {
        Artisan::call('key:generate');
    }
}
