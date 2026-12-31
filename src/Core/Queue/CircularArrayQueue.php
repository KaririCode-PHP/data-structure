<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Queue;

use KaririCode\Contract\DataStructure\Queue;
use KaririCode\DataStructure\Exception\InvalidCapacityException;

/**
 * Shares circular-buffer storage and FIFO operations between the queue and deque.
 *
 * Preconditions: Internal abstract implementation; construct a public queue or deque with positive initial capacity. Queue growth is not bounded by the initial capacity.
 * Thread-safety: Mutable instance; callers must synchronize access.
 *
 * Side effects: Insertion, removal and clear change buffer slots and size; growth reallocates the buffer. No I/O.
 *
 * Example:
 * ```php
 * $queue = new \KaririCode\DataStructure\Core\Queue\ArrayQueue(1);
 * $queue->enqueue('first');
 * $queue->enqueue('second');
 * assert($queue->items() === ['first', 'second']);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Queues
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @internal
 */
abstract class CircularArrayQueue implements Queue
{
    /** @var array<int, mixed> */
    protected array $elements;

    protected int $front = 0;
    protected int $size = 0;
    protected int $capacity;

    /**
     * @throws InvalidCapacityException when $initialCapacity is below 1
     */
    public function __construct(int $initialCapacity = 16)
    {
        if ($initialCapacity < 1) {
            throw InvalidCapacityException::belowOne($initialCapacity);
        }
        $this->capacity = $initialCapacity;
        $this->elements = array_fill(0, $this->capacity, null);
    }

    public function isEmpty(): bool
    {
        return 0 === $this->size;
    }

    public function size(): int
    {
        return $this->size;
    }

    #[\Override]
    public function clear(): void
    {
        $this->elements = array_fill(0, $this->capacity, null);
        $this->front = 0;
        $this->size = 0;
    }

    protected function ensureCapacity(): void
    {
        if ($this->size === $this->capacity) {
            $newCapacity = $this->capacity * 2;
            $newElements = array_fill(0, $newCapacity, null);
            for ($i = 0; $i < $this->size; ++$i) {
                $newElements[$i] = $this->elements[($this->front + $i) % $this->capacity];
            }
            $this->elements = $newElements;
            $this->front = 0;
            $this->capacity = $newCapacity;
        }
    }

    #[\Override]
    public function peek(): mixed
    {
        return $this->isEmpty() ? null : $this->elements[$this->front];
    }

    #[\Override]
    public function dequeue(): mixed
    {
        if ($this->isEmpty()) {
            return null;
        }
        $element = $this->elements[$this->front];
        $this->elements[$this->front] = null;
        $this->front = ($this->front + 1) % $this->capacity;
        --$this->size;

        return $element;
    }

    #[\Override]
    public function enqueue(mixed $element): void
    {
        $this->ensureCapacity();
        $index = ($this->front + $this->size) % $this->capacity;
        $this->elements[$index] = $element;
        ++$this->size;
    }

    public function addLast(mixed $element): void
    {
        $this->enqueue($element);
    }

    public function removeFirst(): mixed
    {
        return $this->dequeue();
    }

    /**
     * The elements from the front to the rear.
     *
     * @return list<mixed>
     */
    public function items(): array
    {
        $items = [];
        for ($i = 0; $i < $this->size; ++$i) {
            $items[] = $this->elements[($this->front + $i) % $this->capacity];
        }

        return $items;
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

    #[\Override]
    public function remove(mixed $element): bool
    {
        for ($i = 0; $i < $this->size; ++$i) {
            $index = ($this->front + $i) % $this->capacity;
            if ($this->elements[$index] === $element) {
                // Shift elements to the left to fill the gap
                for ($j = $index; $j !== ($this->front + $this->size - 1) % $this->capacity; $j = ($j + 1) % $this->capacity) {
                    $this->elements[$j] = $this->elements[($j + 1) % $this->capacity];
                }
                $this->elements[($this->front + $this->size - 1) % $this->capacity] = null;
                --$this->size;

                return true;
            }
        }

        return false;
    }
}
