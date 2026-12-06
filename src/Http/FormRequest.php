<?php

namespace Mini\Framework\Http;

use Mini\Framework\Routing\ProvidesConvenienceMethods;
use Psr\Http\Message\ServerRequestInterface;

abstract class FormRequest
{
    use ProvidesConvenienceMethods;

    protected array $validate;

    public function __construct(public ServerRequestInterface $request)
    {
        $this->validate = $this->validate($request, $this->rules());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    abstract public function rules(): array;

    /**
     * Get the validated data from the request.
     *
     * @param  string|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function validated(mixed $key = null, mixed $default = null): mixed
    {
        return data_get($this->validate, $key, $default);
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->request->{$name}(...$arguments);
    }
}
