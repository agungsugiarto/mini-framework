<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Spatie\Ignition\Contracts\Solution;

class SuggestLivewireMethodNameSolution implements Solution
{
    public function __construct(
        protected string $methodName,
        protected string $componentClass,
        protected string $suggested
    ) {}

    #[\Override]
    public function getSolutionTitle(): string
    {
        return "Possible typo `{$this->componentClass}::{$this->methodName}`";
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [];
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return "Did you mean `{$this->componentClass}::{$this->suggested}`?";
    }

    public function isRunnable(): bool
    {
        return false;
    }
}
