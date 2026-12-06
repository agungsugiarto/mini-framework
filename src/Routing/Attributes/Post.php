<?php

namespace Mini\Framework\Routing\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Post extends Route
{
    public function __construct(string $uri, ?string $name = null, array|string $middleware = [])
    {
        parent::__construct($uri, 'POST', $name, $middleware);
    }
}
