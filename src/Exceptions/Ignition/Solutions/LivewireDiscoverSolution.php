<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Livewire\LivewireComponentsFinder;
use Spatie\Ignition\Contracts\RunnableSolution;

class LivewireDiscoverSolution implements RunnableSolution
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
        return 'You might have forgotten to discover your Livewire components.';
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [
            'Livewire: Artisan Commands' => 'https://laravel-livewire.com/docs/2.x/artisan-commands',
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
        return 'You can discover your Livewire components using `php artisan livewire:discover`.';
    }

    #[\Override]
    public function getRunButtonText(): string
    {
        return 'Run livewire:discover';
    }

    #[\Override]
    public function run(array $parameters = []): void
    {
        app(LivewireComponentsFinder::class)->build();
    }
}
