<?php

namespace Fabricemud\Collection;

class Collection implements \ArrayAccess
{
    protected array $items = [];

    public function __construct(Collection|array $items = [])
    {
        $this->items = $items instanceof static ? $items->toArray() : $items;
    }

    public function newInstance(Collection|array $items = []): static
    {
        return new static($items);
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function has(mixed $key): bool
    {
        return \array_key_exists($key, $this->toArray());
    }

    public function in(mixed $value, bool $strict = false): bool
    {
        return \in_array($value, $this->toArray(), $strict);
    }

    public function get(mixed $key, mixed $default = null): mixed
    {
        return $this->toArray()[$key] ?? $default;
    }

    public function put(mixed $key, mixed $value): self
    {
        if (null === $key) {
            $this->items[] = $value;
        } else {
            $this->items[$key] = $value;
        }

        return $this;
    }

    public function add(mixed $value): self
    {
        return $this->put(null, $value);
    }

    public function set(mixed $key, mixed $value): self
    {
        return $this->put($key, $value);
    }

    public function remove(mixed $key): self
    {
        unset($this->items[$key]);

        return $this;
    }

    public function count(): int
    {
        return \count($this->toArray());
    }

    public function isEmpty(): bool
    {
        return $this->empty();
    }

    public function empty(): bool
    {
        return empty($this->toArray());
    }

    public function keys(): array
    {
        return array_keys($this->toArray());
    }

    public function values(): array
    {
        return array_values($this->toArray());
    }

    public function merge(array $array): self
    {
        return $this->newInstance([$this->toArray(), ...$array]);
    }

    public function first(): mixed
    {
        return $this->toArray()[array_key_first($this->toArray())];
    }

    public function last(): mixed
    {
        return $this->toArray()[array_key_last($this->toArray())];
    }

    public function map(?callable $callback): array
    {
        return array_map($callback, $this->toArray());
    }

    public function each(?callable $callback): array
    {
        return $this->map($callback);
    }

    public function pop(bool $preserve_original = false): self
    {
        if ($preserve_original) {
            $toArray = $this->toArray();
            array_pop($toArray);

            return $this->newInstance($toArray);
        }
        array_pop($this->items);

        return $this;
    }

    public function int(mixed $key, int $default = 0): int
    {
        return (int) $this->get($key, $default);
    }

    public function string(mixed $key, string $default = ''): string
    {
        return (string) $this->get($key, $default);
    }

    public function bool(mixed $key, bool $default = false): bool
    {
        return (bool) $this->get($key, $default);
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->has($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get($offset, null);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->put($offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->remove($offset);
    }
}
