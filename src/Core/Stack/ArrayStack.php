<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Stack;

use KaririCode\Contract\DataStructure\Stack;

/**
 * Keeps the most recently inserted value available first.
 *
 * Preconditions: Null denotes an empty pop or peek; use isEmpty() to distinguish a stored null. Bound growth at the application boundary.
 * Thread-safety: Mutable instance; callers synchronize access.
 *
 * Side effects: Push, pop and clear change the stack. Reading items allocates a top-first list; no I/O.
 *
 * Example:
 * ```php
 * $stack = new \KaririCode\DataStructure\Core\Stack\ArrayStack();
 * $stack->push('first');
 * $stack->push('last');
 * assert($stack->pop() === 'last');
 * assert($stack->peek() === 'first');
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Stacks
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class ArrayStack implements Stack
{
    /** @var list<mixed> */
    private array $elements = [];

    #[\Override]
    public function push(mixed $element): void
    {
        $this->elements[] = $element;
    }

    #[\Override]
    public function pop(): mixed
    {
        if ($this->isEmpty()) {
            return null;
        }

        return array_pop($this->elements);
    }

    #[\Override]
    public function peek(): mixed
    {
        $last = array_key_last($this->elements);

        return null === $last ? null : $this->elements[$last];
    }

    public function isEmpty(): bool
    {
        return empty($this->elements);
    }

    public function size(): int
    {
        return \count($this->elements);
    }

    public function clear(): void
    {
        $this->elements = [];
    }

    /**
     * The elements, the last one pushed first.
     *
     * @return list<mixed>
     */
    public function items(): array
    {
        return array_reverse($this->elements);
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
