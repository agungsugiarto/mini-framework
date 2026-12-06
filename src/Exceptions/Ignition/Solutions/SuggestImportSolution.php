<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions;

use Spatie\Ignition\Contracts\Solution;

class SuggestImportSolution implements Solution
{
    protected string $class;

    public function __construct(string $class = '')
    {
        $this->class = $class;
    }

    #[\Override]
    public function getSolutionTitle(): string
    {
        return 'A class import is missing';
    }

    #[\Override]
    public function getSolutionDescription(): string
    {
        return 'You have a missing class import. Try importing this class: `'.$this->class.'`.';
    }

    #[\Override]
    public function getDocumentationLinks(): array
    {
        return [];
    }
}
