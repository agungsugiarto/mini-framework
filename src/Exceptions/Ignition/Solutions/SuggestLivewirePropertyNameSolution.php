<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Spatie\Ignition\Contracts\Solution;

class SuggestLivewirePropertyNameSolution implements Solution
{
    public function __construct(
        protected string $variableName,
        protected string $componentClass,
        protected string $suggested,
    ) {}

    #[\Override]
    public function getSolutionTitle(): string
    {
        return "Possible typo {$this->variableName}";
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [];
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return "Did you mean `$this->suggested`?";
    }

    public function isRunnable(): bool
    {
        return false;
    }
}
