<?php

namespace Mini\Framework\Routing\Attributes;

use Attribute;
use InvalidArgumentException;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Route
{
    public readonly array $methods;

    public readonly array $middleware;

    public function __construct(
        public readonly string $uri,
        array|string $methods = 'GET',
        public readonly ?string $name = null,
        array|string $middleware = []
    ) {
        $methods = array_values(array_unique(array_map(strtoupper(...), (array) $methods)));

        if ($methods === [] || in_array('', $methods, true)) {
            throw new InvalidArgumentException('A route attribute must declare at least one HTTP method.');
        }

        $this->methods = $methods;
        $this->middleware = is_array($middleware) ? $middleware : explode('|', $middleware);
    }
}
