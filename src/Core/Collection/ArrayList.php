<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Collection;

use KaririCode\Contract\DataStructure\Structural\Collection;
use KaririCode\DataStructure\Exception\IndexOutOfRangeException;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;

/**
 * Keeps an insertion-ordered batch of values for positional access.
 *
 * Preconditions: Use an existing integer index (numeric-string array keys also work) for get() or set(); missing indices are rejected. Bound the number of values at the application boundary.
 * Thread-safety: Mutable instance; do not share unsynchronized writes.
 *
 * Side effects: Insertion, replacement, removal and clear change the collection; there is no I/O.
 *
 * Example:
 * ```php
 * $list = new \KaririCode\DataStructure\Core\Collection\ArrayList();
 * $list->add('first');
 * $list->add('second');
 * assert($list->get(1) === 'second');
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @api
 */
class ArrayList implements Collection
{
    /** @var array<int, mixed> */
    private array $elements = [];

    #[\Override]
    public function add(mixed $element): void
    {
        $this->elements[] = $element;
    }

    #[\Override]
    public function addAll(Collection $collection): void
    {
        foreach ($collection->getItems() as $element) {
            $this->add($element);
        }
    }

    #[\Override]
    public function remove(mixed $element): bool
    {
        $index = array_search($element, $this->elements, true);

        if (false !== $index) {
            array_splice($this->elements, $index, 1);

            return true;
        }

        return false;
    }

    #[\Override]
    public function contains(mixed $element): bool
    {
        return \in_array($element, $this->elements, true);
    }

    #[\Override]
    public function find(mixed $element): ?int
    {
        $index = array_search($element, $this->elements, true);

        return \is_int($index) ? $index : null;
    }

    /**
     * @return array<int, mixed>
     */
    #[\Override]
    public function getItems(): array
    {
        return $this->elements;
    }

    #[\Override]
    public function clear(): void
    {
        $this->elements = [];
    }

    #[\Override]
    public function size(): int
    {
        return \count($this->elements);
    }

    #[\Override]
    public function get(mixed $index): mixed
    {
        if (! $this->isValidArrayKey($index)) {
            throw InvalidKeyTypeException::notIntOrString(get_debug_type($index));
        }

        if (! \array_key_exists($index, $this->elements)) {
            throw IndexOutOfRangeException::noElementAt($index);
        }

        return $this->elements[$index];
    }

    #[\Override]
    public function set(mixed $index, mixed $element): void
    {
        /** @psalm-suppress DocblockTypeContradiction The contract documents an int index; the check still guards callers without static analysis. */
        if (! $this->isValidArrayKey($index)) {
            throw InvalidKeyTypeException::notIntOrString(get_debug_type($index));
        }

        if (! \array_key_exists($index, $this->elements)) {
            throw IndexOutOfRangeException::noElementAt($index);
        }

        $this->elements[$index] = $element;
    }

    /**
     * @phpstan-assert-if-true int|string $key
     *
     * @psalm-assert-if-true int|string $key
     */
    private function isValidArrayKey(mixed $key): bool
    {
        return \is_int($key) || \is_string($key);
    }
}
