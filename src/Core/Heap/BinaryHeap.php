<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Heap;

use KaririCode\Contract\DataStructure\Behavioral\Comparable;
use KaririCode\Contract\DataStructure\Behavioral\Countable;
use KaririCode\Contract\DataStructure\Heap;
use KaririCode\DataStructure\Exception\IndexOutOfRangeException;

/**
 * Selects the next minimum or maximum value from an in-memory priority heap.
 *
 * Preconditions: Pass 'min' or 'max' as the heap type and mutually comparable values. Comparable objects supply comparison through compareTo(). insert() takes an index from 0 to size(), but the heap order decides where the element ends up. Arbitrary value removal first searches the heap. Bound collection growth before insertion.
 * Thread-safety: Mutable instance; do not share unsynchronized writes.
 *
 * Side effects: Insertion, removal and polling reorder heap storage; no I/O other than effects of comparison code owned by the caller.
 *
 * Example:
 * ```php
 * $heap = new \KaririCode\DataStructure\Core\Heap\BinaryHeap('min');
 * $heap->add(10);
 * $heap->add(3);
 * assert($heap->poll() === 3);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Heaps
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class BinaryHeap implements Heap, Countable
{
    /** @var array<int, mixed> */
    private array $heap;

    private string $type;

    public function __construct(string $type = 'min')
    {
        $this->heap = [];
        $this->type = $type;
    }

    #[\Override]
    public function add(mixed $element): void
    {
        $this->heap[] = $element;
        $this->heapifyUp();
    }

    #[\Override]
    public function insert(int $index, mixed $element): void
    {
        // Inserting at a specific index is not typical for a binary heap
        // but we'll implement it to satisfy the interface
        $size = $this->size();
        if ($index < 0 || $index > $size) {
            throw IndexOutOfRangeException::noElementAt($index);
        }
        if ($index === $size) {
            $this->heap[] = $element;
            $this->heapifyUp();

            return;
        }

        $displaced = $this->heap[$index];
        $this->heap[$index] = $element;
        $this->heapifyUp($index);
        $this->heapifyDown($index);

        // The element that held the index stays in the heap: it goes to the end.
        $this->heap[] = $displaced;
        $this->heapifyUp();
    }

    #[\Override]
    public function poll(): mixed
    {
        if ($this->isEmpty()) {
            return null;
        }

        $root = $this->heap[0];
        $lastElement = array_pop($this->heap);

        if (! $this->isEmpty()) {
            $this->heap[0] = $lastElement;
            $this->heapifyDown();
        }

        return $root;
    }

    #[\Override]
    public function remove(mixed $element): bool
    {
        $index = array_search($element, $this->heap, true);
        if (false === $index) {
            return false;
        }

        $lastElement = array_pop($this->heap);

        if ($index < $this->size()) {
            $this->heap[$index] = $lastElement;
            $this->heapifyUp($index);
            $this->heapifyDown($index);
        }

        return true;
    }

    #[\Override]
    public function peek(): mixed
    {
        return $this->heap[0] ?? null;
    }

    #[\Override]
    public function size(): int
    {
        return \count($this->heap);
    }

    public function isEmpty(): bool
    {
        return empty($this->heap);
    }

    private function heapifyUp(?int $index = null): void
    {
        $index ??= $this->size() - 1;
        while ($index > 0) {
            $parentIndex = ($index - 1) >> 1;
            if ($this->compare($this->heap[$index], $this->heap[$parentIndex])) {
                $this->swap($index, $parentIndex);
                $index = $parentIndex;
            } else {
                break;
            }
        }
    }

    private function heapifyDown(int $index = 0): void
    {
        $size = $this->size();

        while (true) {
            $leftChild = ($index << 1) + 1;
            $rightChild = ($index << 1) + 2;
            $largest = $index;

            if ($leftChild < $size && $this->compare($this->heap[$leftChild], $this->heap[$largest])) {
                $largest = $leftChild;
            }

            if ($rightChild < $size && $this->compare($this->heap[$rightChild], $this->heap[$largest])) {
                $largest = $rightChild;
            }

            if ($largest !== $index) {
                $this->swap($index, $largest);
                $index = $largest;
            } else {
                break;
            }
        }
    }

    private function swap(int $i, int $j): void
    {
        [$this->heap[$i], $this->heap[$j]] = [$this->heap[$j], $this->heap[$i]];
    }

    private function compare(mixed $a, mixed $b): bool
    {
        if ($a instanceof Comparable && $b instanceof Comparable) {
            return 'min' === $this->type
                ? $a->compareTo($b) < 0
                : $a->compareTo($b) > 0;
        }

        return 'min' === $this->type ? $a < $b : $a > $b;
    }
}
