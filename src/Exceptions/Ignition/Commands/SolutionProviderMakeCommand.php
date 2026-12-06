<?php

namespace Mini\Framework\Exceptions\Ignition\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\GeneratorCommand;

#[Signature('ignition:make-solution-provider')]
#[Description('Create a new custom Ignition solution provider class')]
class SolutionProviderMakeCommand extends GeneratorCommand
{
    protected $type = 'Solution Provider';

    #[\Override]
    protected function getStub(): string
    {
        return __DIR__.'/stubs/solution-provider.stub';
    }

    #[\Override]
    protected function getDefaultNamespace($rootNamespace)
    {
        return "{$rootNamespace}\\SolutionProviders";
    }
}
