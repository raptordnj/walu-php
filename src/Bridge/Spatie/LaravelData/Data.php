<?php

declare(strict_types=1);

namespace Walu\Bridge\Spatie\LaravelData;

use JsonSerializable;
use ReflectionClass;
use ReflectionNamedType;
use Walu\Bridge\Laravel\Contracts\Support\Arrayable;
use Walu\Bridge\Laravel\Contracts\Support\Jsonable;

abstract class Data implements Arrayable, Jsonable, JsonSerializable
{
    public static function from(mixed $payload): static
    {
        if (is_object($payload)) {
            if (method_exists($payload, 'toArray')) {
                $payload = $payload->toArray();
            } else {
                $payload = get_object_vars($payload);
            }
        }

        $payload = is_array($payload) ? $payload : [];

        $reflection = new ReflectionClass(static::class);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return $reflection->newInstance();
        }

        $args = [];
        foreach ($constructor->getParameters() as $parameter) {
            $name = $parameter->getName();
            if (array_key_exists($name, $payload)) {
                $args[] = $payload[$name];
                continue;
            }

            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && $type->allowsNull()) {
                $args[] = null;
                continue;
            }

            $args[] = $parameter->isDefaultValueAvailable() ? $parameter->getDefaultValue() : null;
        }

        return $reflection->newInstanceArgs($args);
    }

    /**
     * @param iterable<mixed> $items
     * @return array<int, array<string, mixed>>
     */
    public static function collection(iterable $items): array
    {
        $rows = [];
        foreach ($items as $item) {
            $rows[] = static::from($item)->toArray();
        }

        return $rows;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public function toJson($options = 0): string
    {
        return json_encode($this->toArray(), (int) $options) ?: '';
    }

    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
