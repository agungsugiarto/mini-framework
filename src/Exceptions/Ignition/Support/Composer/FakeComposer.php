<?php

namespace Mini\Framework\Exceptions\Ignition\Support\Composer;

class FakeComposer implements Composer
{
    /** @return array<string, mixed> */
    #[\Override]
    public function getClassMap(): array
    {
        return [];
    }

    /** @return array<string, mixed> */
    #[\Override]
    public function getPrefixes(): array
    {
        return [];
    }

    /** @return array<string, mixed> */
    #[\Override]
    public function getPrefixesPsr4(): array
    {
        return [];
    }
}
