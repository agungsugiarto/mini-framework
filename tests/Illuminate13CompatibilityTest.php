<?php

use Mini\Framework\Exceptions\Ignition\Recorders\DumpRecorder\HtmlDumper;
use Mini\Framework\Exceptions\Ignition\Support\FlareLogHandler;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class Illuminate13CompatibilityTest extends TestCase
{
    #[Test]
    public function it_supports_monolog_three_records_and_symfony_eight_dumpers(): void
    {
        $this->assertTrue(class_exists(FlareLogHandler::class));

        $dump = (new HtmlDumper)->dumpVariable('compatibility');

        $this->assertStringContainsString('compatibility', $dump);
    }

    #[Test]
    public function it_preserves_legacy_exception_handler_property_overrides(): void
    {
        $this->assertInstanceOf(
            Mini\Framework\Exceptions\Handler::class,
            new LegacyApplicationExceptionHandler
        );
    }
}

class LegacyApplicationExceptionHandler extends Mini\Framework\Exceptions\Handler
{
    protected $dontReport = [];
}
