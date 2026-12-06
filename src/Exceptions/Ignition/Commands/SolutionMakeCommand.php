<?php

namespace Mini\Framework\Exceptions\Ignition\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputOption;

#[Signature('ignition:make-solution')]
#[Description('Create a new custom Ignition solution class')]
class SolutionMakeCommand extends GeneratorCommand
{
    protected $type = 'Solution';

    #[\Override]
    protected function getStub(): string
    {
        return $this->option('runnable')
            ? __DIR__.'/stubs/runnable-solution.stub'
            : __DIR__.'/stubs/solution.stub';
    }

    #[\Override]
    protected function getDefaultNamespace($rootNamespace)
    {
        return "{$rootNamespace}\\Solutions";
    }

    /** @return array<int, mixed> */
    #[\Override]
    protected function getOptions(): array
    {
        return [
            ['runnable', null, InputOption::VALUE_NONE, 'Create runnable solution'],
        ];
    }
}
