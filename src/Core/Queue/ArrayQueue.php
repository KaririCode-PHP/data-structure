<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Queue;

use KaririCode\Contract\DataStructure\Queue;

/**
 * Keeps pending work in first-in, first-out order using circular storage.
 *
 * Preconditions: Initial capacity must be positive. Null denotes an empty removal or peek; use isEmpty() to distinguish a stored null. Bound growth at the application boundary.
 * Thread-safety: Mutable instance; do not share unsynchronized writes.
 *
 * Side effects: Enqueue and dequeue change queue boundaries; growth allocates a larger buffer. No I/O.
 *
 * Example:
 * ```php
 * $queue = new \KaririCode\DataStructure\Core\Queue\ArrayQueue(2);
 * $queue->enqueue('first');
 * $queue->enqueue('second');
 * assert($queue->dequeue() === 'first');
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
class ArrayQueue extends CircularArrayQueue implements Queue
{
    #[\Override]
    public function add(mixed $element): void
    {
        $this->enqueue($element);
    }
}
