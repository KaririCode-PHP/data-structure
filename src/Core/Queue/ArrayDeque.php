<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Queue;

use KaririCode\Contract\DataStructure\Deque;

/**
 * Schedules values from either end of an in-memory double-ended queue.
 *
 * Preconditions: Initial capacity must be positive. Null denotes an empty removal or peek; use isEmpty() to distinguish a stored null. Bound growth at the application boundary.
 * Thread-safety: Mutable instance; do not share unsynchronized writes.
 *
 * Side effects: Insertion and removal move the queue boundary; growth allocates a larger buffer. No I/O.
 *
 * Example:
 * ```php
 * $deque = new \KaririCode\DataStructure\Core\Queue\ArrayDeque(2);
 * $deque->addFirst('first');
 * $deque->addLast('last');
 * assert($deque->removeLast() === 'last');
 * assert($deque->removeFirst() === 'first');
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Queues
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class ArrayDeque extends CircularArrayQueue implements Deque
{
    #[\Override]
    public function addFirst(mixed $element): void
    {
        $this->ensureCapacity();
        $this->front = ($this->front - 1 + $this->capacity) % $this->capacity;
        $this->elements[$this->front] = $element;
        ++$this->size;
    }

    #[\Override]
    public function removeLast(): mixed
    {
        if ($this->isEmpty()) {
            return null;
        }
        $index = ($this->front + $this->size - 1) % $this->capacity;
        $element = $this->elements[$index];
        $this->elements[$index] = null;
        --$this->size;

        return $element;
    }

    #[\Override]
    public function peekLast(): mixed
    {
        if ($this->isEmpty()) {
            return null;
        }
        $index = ($this->front + $this->size - 1) % $this->capacity;

        return $this->elements[$index];
    }

    #[\Override]
    public function add(mixed $element): void
    {
        $this->addLast($element);
    }
}
