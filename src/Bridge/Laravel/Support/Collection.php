<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support;

use ArrayAccess;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use Traversable;
use Walu\Bridge\Laravel\Contracts\Support\Arrayable;
use Walu\Bridge\Laravel\Contracts\Support\Jsonable;

class Collection implements ArrayAccess, Arrayable, Countable, IteratorAggregate, JsonSerializable, Jsonable
{
    /** @var array<int|string, mixed> */
    protected array $items;

    /**
     * @param iterable<int|string, mixed> $items
     */
    public function __construct(iterable $items = [])
    {
        $this->items = is_array($items) ? $items : iterator_to_array($items, true);
    }

    /**
     * @return array<int|string, mixed>
     */
    public function all(): array
    {
        return $this->items;
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function toJson(int $options = 0): string
    {
        return json_encode($this->items, $options | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
    }

    public function jsonSerialize(): mixed
    {
        return $this->items;
    }

    public function get(int|string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->items) ? $this->items[$key] : $default;
    }

    public function first(?callable $callback = null, mixed $default = null): mixed
    {
        if ($callback === null) {
            foreach ($this->items as $item) {
                return $item;
            }
            return $default;
        }

        foreach ($this->items as $key => $value) {
            if ($callback($value, $key)) {
                return $value;
            }
        }

        return $default;
    }

    public function last(?callable $callback = null, mixed $default = null): mixed
    {
        if ($callback === null) {
            if ($this->items === []) {
                return $default;
            }
            return array_values($this->items)[count($this->items) - 1];
        }

        $result = $default;
        foreach ($this->items as $key => $value) {
            if ($callback($value, $key)) {
                $result = $value;
            }
        }

        return $result;
    }

    public function map(callable $callback): self
    {
        $items = [];
        foreach ($this->items as $key => $value) {
            $items[$key] = $callback($value, $key);
        }
        return new self($items);
    }

    public function filter(?callable $callback = null): self
    {
        if ($callback === null) {
            return new self(array_filter($this->items));
        }

        $items = [];
        foreach ($this->items as $key => $value) {
            if ($callback($value, $key)) {
                $items[$key] = $value;
            }
        }

        return new self($items);
    }

    public function reduce(callable $callback, mixed $initial = null): mixed
    {
        return array_reduce($this->items, $callback, $initial);
    }

    public function pluck(string $value, ?string $key = null): self
    {
        $items = [];
        foreach ($this->items as $item) {
            if (! is_array($item) && ! is_object($item)) {
                continue;
            }
            $itemValue = is_array($item) ? ($item[$value] ?? null) : ($item->{$value} ?? null);
            if ($key === null) {
                $items[] = $itemValue;
                continue;
            }
            $itemKey = is_array($item) ? ($item[$key] ?? null) : ($item->{$key} ?? null);
            if ($itemKey !== null) {
                $items[$itemKey] = $itemValue;
            }
        }
        return new self($items);
    }

    public function values(): self
    {
        return new self(array_values($this->items));
    }

    public function keys(): self
    {
        return new self(array_keys($this->items));
    }

    public function merge(iterable $items): self
    {
        $array = is_array($items) ? $items : iterator_to_array($items, true);
        return new self(array_merge($this->items, $array));
    }

    public function each(callable $callback): self
    {
        foreach ($this->items as $key => $value) {
            $callback($value, $key);
        }
        return $this;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function push(mixed ...$values): self
    {
        foreach ($values as $value) {
            $this->items[] = $value;
        }
        return $this;
    }

    public function getIterator(): Traversable
    {
        yield from $this->items;
    }

    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists($offset, $this->items);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
            return;
        }

        $this->items[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }
}
