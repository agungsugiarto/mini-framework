<?php

namespace Mini\Framework\Routing\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Middleware
{
    public readonly array $middleware;

    public function __construct(array|string $middleware)
    {
        $this->middleware = is_array($middleware) ? $middleware : explode('|', $middleware);
    }
}
