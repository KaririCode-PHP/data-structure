<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Collection;

use KaririCode\Contract\DataStructure\Structural\Collection;
use KaririCode\DataStructure\Exception\ElementNotFoundException;
use KaririCode\DataStructure\Exception\IndexOutOfRangeException;

/**
 * Keeps a sequence of values in linked nodes so appending does not relocate existing nodes.
 *
 * Preconditions: An integer denotes an index; another value denotes an element lookup. Value searches and arbitrary index access traverse the list. Do not mutate returned node links while the list owns them.
 * Thread-safety: Mutable instance; callers synchronize access and mutation of exposed nodes.
 *
 * Side effects: Writes rewire nodes and change the list; a clone copies the nodes, not necessarily their payload objects. No I/O.
 *
 * Example:
 * ```php
 * $list = new \KaririCode\DataStructure\Core\Collection\LinkedList();
 * $list->add('first');
 * $list->add('second');
 * assert($list->remove('first'));
 * assert($list->get(0) === 'second');
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Collections
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class LinkedList implements Collection
{
    private ?Node $head = null;
    private ?Node $tail = null;
    private int $size = 0;

    #[\Override]
    public function add(mixed $element): void
    {
        $newNode = new Node($element, $this->tail);
        if ($this->tail) {
            $this->tail->next = $newNode;
        } else {
            $this->head = $newNode;
        }
        $this->tail = $newNode;
        ++$this->size;
    }

    #[\Override]
    public function addAll(Collection $collection): void
    {
        foreach ($this->elementsOf($collection) as $element) {
            $this->add($element);
        }
    }

    #[\Override]
    public function remove(mixed $element): bool
    {
        $current = $this->head;
        while (null !== $current) {
            if ($current->data === $element) {
                if ($current->prev) {
                    $current->prev->next = $current->next;
                } else {
                    $this->head = $current->next;
                }
                if ($current->next) {
                    $current->next->prev = $current->prev;
                } else {
                    $this->tail = $current->prev;
                }
                --$this->size;

                return true;
            }
            $current = $current->next;
        }

        return false;
    }

    #[\Override]
    public function contains(mixed $element): bool
    {
        return null !== $this->find($element);
    }

    #[\Override]
    public function find(mixed $element): ?Node
    {
        $current = $this->head;
        while (null !== $current) {
            if ($current->data === $element) {
                return $current;
            }
            $current = $current->next;
        }

        return null;
    }

    #[\Override]
    public function clear(): void
    {
        $this->head = null;
        $this->tail = null;
        $this->size = 0;
    }

    public function isEmpty(): bool
    {
        return 0 === $this->size;
    }

    /**
     * The elements in insertion order.
     *
     * @return list<mixed>
     */
    public function items(): array
    {
        $items = [];
        $current = $this->head;
        while (null !== $current) {
            $items[] = $current->data;
            $current = $current->next;
        }

        return $items;
    }

    /**
     * The elements, under the name that Contract 2.x declares.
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
    public function size(): int
    {
        return $this->size;
    }

    #[\Override]
    public function get(mixed $index): mixed
    {
        $node = $this->findNode($index);
        if (null === $node) {
            throw \is_int($index) ? IndexOutOfRangeException::noElementAt($index) : ElementNotFoundException::noEqualElement();
        }

        return $node->data;
    }

    #[\Override]
    public function set(mixed $index, mixed $element): void
    {
        $node = $this->findNode($index);
        if (null === $node) {
            /** @psalm-suppress RedundantConditionGivenDocblockType, DocblockTypeContradiction The contract documents an int index; a list also finds a node by its value, so the check still tells the two failures apart (E-077). */
            throw \is_int($index) ? IndexOutOfRangeException::noElementAt($index) : ElementNotFoundException::noEqualElement();
        }
        $node->data = $element;
    }

    private function findNode(mixed $key): ?Node
    {
        if (\is_int($key)) {
            return $this->findNodeByIndex($key);
        }

        return $this->findNodeByValue($key);
    }

    private function findNodeByIndex(int $index): ?Node
    {
        if ($index < 0 || $index >= $this->size) {
            return null;
        }
        $current = $this->head;
        for ($i = 0; $i < $index; ++$i) {
            $current = $current?->next;
        }

        return $current;
    }

    private function findNodeByValue(mixed $value): ?Node
    {
        $current = $this->head;
        while (null !== $current) {
            if ($this->compareValues($current->data, $value)) {
                return $current;
            }
            $current = $current->next;
        }

        return null;
    }

    private function compareValues(mixed $a, mixed $b): bool
    {
        if (\is_object($a) && \is_object($b)) {
            return $a == $b;
        }

        return $a === $b;
    }

    /**
     * Clone method to ensure deep copy of nodes.
     */
    public function __clone()
    {
        $newList = new LinkedList();
        $current = $this->head;
        while (null !== $current) {
            $newList->add($current->data);
            $current = $current->next;
        }
        $this->head = $newList->head;
        $this->tail = $newList->tail;
    }

    /**
     * The elements of any collection, read through the name that the installed Contract declares: getItems()
     * in 2.x, items() in 3.0. The class of the collection may use the other name for something else.
     * A list of this package is read through getItems(), which calls items(), so an override of either counts.
     * The parameter is an object, so that the analysis does not depend on the installed Contract.
     *
     * @return array<array-key, mixed>
     */
    private function elementsOf(object $collection): array
    {
        $ownList = $collection instanceof ArrayList || $collection instanceof LinkedList;
        // An analyser reads one Contract, so it takes method_exists() for always true or always false.
        $declaresItems = \in_array('items', get_class_methods(Collection::class), true);
        $query = [$collection, $declaresItems && ! $ownList ? 'items' : 'getItems'];
        // The analysers read only the installed Contract, and it declares one of the two names (E-077).
        \assert(\is_callable($query));

        /** @var array<array-key, mixed> each Contract returns an array here; the analysers do not type a call whose name is computed (E-077) */
        return $query();
    }
}
