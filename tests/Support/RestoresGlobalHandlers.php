<?php

namespace Tests\Support;

use Throwable;

trait RestoresGlobalHandlers
{
    protected $errorHandlerAtStart;

    protected $exceptionHandlerAtStart;

    protected function captureGlobalHandlers()
    {
        $this->errorHandlerAtStart = set_error_handler(static function () {
            return false;
        });
        restore_error_handler();

        $this->exceptionHandlerAtStart = set_exception_handler(static function (Throwable $exception) {});
        restore_exception_handler();
    }

    protected function restoreGlobalHandlers()
    {
        while ($this->currentErrorHandler() !== $this->errorHandlerAtStart) {
            if (! restore_error_handler()) {
                break;
            }
        }

        while ($this->currentExceptionHandler() !== $this->exceptionHandlerAtStart) {
            if (! restore_exception_handler()) {
                break;
            }
        }
    }

    private function currentErrorHandler()
    {
        $handler = set_error_handler(static function () {
            return false;
        });
        restore_error_handler();

        return $handler;
    }

    private function currentExceptionHandler()
    {
        $handler = set_exception_handler(static function (Throwable $exception) {});
        restore_exception_handler();

        return $handler;
    }
}
