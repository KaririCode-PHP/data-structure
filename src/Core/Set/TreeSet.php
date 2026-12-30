<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Set;

use KaririCode\Contract\DataStructure\Set;
use KaririCode\DataStructure\Core\Map\TreeMap;

/**
 * Keeps unique sorted values and supports set operations without changing either operand.
 *
 * Preconditions: Values use the stable PHP ordering of TreeMap; mixed types may compare as equivalent. The inputs must remain within caller-controlled resource limits.
 * Thread-safety: Mutable instance; callers synchronize writes and access.
 *
 * Side effects: Add, remove and clear mutate the set. A clone is independent of the original; elements that are objects stay the same objects. Union, intersection and difference allocate a new set; no I/O.
 *
 * Example:
 * ```php
 * $set = new \KaririCode\DataStructure\Core\Set\TreeSet();
 * $set->add(2);
 * $set->add(1);
 * $set->add(1);
 * assert($set->items() === [1, 2]);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Sets
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @implements \IteratorAggregate<int, mixed>
 * @implements Set<mixed>
 * @api
 */
class TreeSet implements Set, \IteratorAggregate
{
    private TreeMap $map;

    public function __construct()
    {
        $this->map = new TreeMap();
    }

    /**
     * Copies the map, so that a write to the clone leaves the original as it was.
     */
    public function __clone()
    {
        $this->map = clone $this->map;
    }

    #[\Override]
    public function add(mixed $element): void
    {
        if (null === $this->map->get($element)) {
            $this->map->put($element, true);
        }
    }

    #[\Override]
    public function remove(mixed $element): bool
    {
        return $this->map->remove($element);
    }

    #[\Override]
    public function clear(): void
    {
        $this->map = new TreeMap();
    }

    #[\Override]
    public function contains(mixed $element): bool
    {
        return null !== $this->map->get($element);
    }

    public function size(): int
    {
        return $this->map->size();
    }

    #[\Override]
    public function union(Set $other): TreeSet
    {
        $resultSet = new TreeSet();
        foreach ($this as $item) {
            $resultSet->add($item);
        }
        foreach ($other as $item) {
            $resultSet->add($item);
        }

        return $resultSet;
    }

    #[\Override]
    public function intersection(Set $other): TreeSet
    {
        $resultSet = new TreeSet();
        foreach ($this as $item) {
            if ($other->contains($item)) {
                $resultSet->add($item);
            }
        }

        return $resultSet;
    }

    #[\Override]
    public function difference(Set $other): TreeSet
    {
        $resultSet = new TreeSet();
        foreach ($this as $item) {
            if (! $other->contains($item)) {
                $resultSet->add($item);
            }
        }

        return $resultSet;
    }

    #[\Override]
    public function find(mixed $element): mixed
    {
        return $this->contains($element) ? $element : null;
    }

    /**
     * @return \Traversable<int, mixed>
     */
    #[\Override]
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->map->keys());
    }

    /**
     * The elements in their sorted order.
     *
     * @return list<mixed>
     */
    public function items(): array
    {
        $elements = [];
        foreach ($this as $item) {
            $elements[] = $item;
        }

        return $elements;
    }

    /**
     * The elements, under the name they had before 2.2.0.
     *
     * @deprecated 2.2.0 Use items().
     *
     * @return list<mixed>
     */
    public function getItems(): array
    {
        return $this->items();
    }
}
