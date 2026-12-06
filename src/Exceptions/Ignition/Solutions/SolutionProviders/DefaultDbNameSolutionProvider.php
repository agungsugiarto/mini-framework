<?php

namespace Mini\Framework\Exceptions\Ignition\Solutions\SolutionProviders;

use Illuminate\Database\QueryException;
use Mini\Framework\Exceptions\Ignition\Solutions\SuggestUsingCorrectDbNameSolution;
use Spatie\Ignition\Contracts\HasSolutionsForThrowable;
use Throwable;

class DefaultDbNameSolutionProvider implements HasSolutionsForThrowable
{
    const int MYSQL_UNKNOWN_DATABASE_CODE = 1049;

    #[\Override]
    public function canSolve(Throwable $throwable): bool
    {
        if (! $throwable instanceof QueryException) {
            return false;
        }

        if ($throwable->getCode() !== self::MYSQL_UNKNOWN_DATABASE_CODE) {
            return false;
        }

        if (! in_array(env('DB_DATABASE'), ['homestead', 'laravel'])) {
            return false;
        }

        return true;
    }

    #[\Override]
    public function getSolutions(Throwable $throwable): array
    {
        return [new SuggestUsingCorrectDbNameSolution];
    }
}
