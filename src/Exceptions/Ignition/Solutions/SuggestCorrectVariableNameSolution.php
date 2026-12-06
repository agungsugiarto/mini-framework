<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Spatie\Ignition\Contracts\Solution;

class SuggestCorrectVariableNameSolution implements Solution
{
    protected ?string $variableName;

    protected ?string $viewFile;

    protected ?string $suggested;

    public function __construct(?string $variableName = null, ?string $viewFile = null, ?string $suggested = null)
    {
        $this->variableName = $variableName;

        $this->viewFile = $viewFile;

        $this->suggested = $suggested;
    }

    #[\Override]
    public function getSolutionTitle(): string
    {
        return 'Possible typo $'.$this->variableName;
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [];
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return "Did you mean `$$this->suggested`?";
    }

    public function isRunnable(): bool
    {
        return false;
    }
}
