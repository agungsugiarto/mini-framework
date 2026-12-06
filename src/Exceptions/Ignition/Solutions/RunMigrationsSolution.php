<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Illuminate\Support\Facades\Artisan;
use Spatie\Ignition\Contracts\RunnableSolution;

class RunMigrationsSolution implements RunnableSolution
{
    protected string $customTitle;

    public function __construct(string $customTitle = '')
    {
        $this->customTitle = $customTitle;
    }

    #[\Override]
    public function getSolutionTitle(): string
    {
        return $this->customTitle;
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return 'You might have forgotten to run your database migrations.';
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [
            'Database: Running Migrations docs' => 'https://laravel.com/docs/master/migrations#running-migrations',
        ];
    }

    #[\Override]
    public function getRunParameters(): array
    {
        return [];
    }

    #[\Override]
    public function getSolutionActionDescription(): string
    {
        return 'You can try to run your migrations using `php artisan migrate`.';
    }

    #[\Override]
    public function getRunButtonText(): string
    {
        return 'Run migrations';
    }

    #[\Override]
    public function run(array $parameters = []): void
    {
        Artisan::call('migrate');
    }
}
