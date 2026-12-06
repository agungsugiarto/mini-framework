<?php

namespace Mini\Framework\Routing;

use Closure as BaseClosure;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Pipeline\Pipeline as BasePipeline;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

/**
 * This extended pipeline catches any exceptions that occur during each slice.
 *
 * The exceptions are converted to HTTP responses for proper middleware handling.
 */
class Pipeline extends BasePipeline
{
    /**
     * Get a Closure that represents a slice of the application onion.
     *
     * @return BaseClosure
     */
    #[\Override]
    protected function carry(): BaseClosure
    {
        return function ($stack, $pipe) {
            return function ($passable) use ($stack, $pipe) {
                try {
                    $slice = parent::carry();

                    return ($slice($stack, $pipe))($passable);
                } catch (Throwable $e) {
                    return $this->handleException($passable, $e);
                }
            };
        };
    }

    /**
     * Get the initial slice to begin the stack call.
     *
     * @return BaseClosure
     */
    #[\Override]
    protected function prepareDestination(BaseClosure $destination): BaseClosure
    {
        return function ($passable) use ($destination) {
            try {
                return $destination($passable);
            } catch (Throwable $e) {
                return $this->handleException($passable, $e);
            }
        };
    }

    /**
     * Handle the given exception.
     *
     * @param  mixed  $passable
     * @return mixed
     */
    #[\Override]
    protected function handleException(mixed $passable, Throwable $e): ResponseInterface
    {
        if (! $this->container->bound(ExceptionHandler::class) || ! $passable instanceof ServerRequestInterface) {
            throw $e;
        }

        $handler = $this->container->make(ExceptionHandler::class);

        $handler->report($e);

        return $handler->render($passable, $e);
    }
}
