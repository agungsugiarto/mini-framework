<?php

namespace Mini\Framework\Exceptions\Ignition\Exceptions;

use Spatie\Ignition\Contracts\ProvidesSolution;
use Spatie\Ignition\Contracts\Solution;

class ViewExceptionWithSolution extends ViewException implements ProvidesSolution
{
    protected Solution $solution;

    public function setSolution(Solution $solution): void
    {
        $this->solution = $solution;
    }

    #[\Override]
    public function getSolution(): Solution
    {
        return $this->solution;
    }
}
