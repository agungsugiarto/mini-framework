<?php

namespace Mini\Framework\Routing\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class Group
{
    public function __construct(
        public readonly string $prefix = '',
        public readonly ?string $as = null,
        public readonly array|string $middleware = [],
        public readonly ?string $namespace = null
    ) {}
}
