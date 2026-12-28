<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Collection;

/**
 * Carries a list payload and its two adjacent node references.
 *
 * Preconditions: Links must maintain a consistent acyclic list; a standalone node does not validate or attach itself to a list.
 * Thread-safety: Mutable links; not safe for concurrent unsynchronized updates.
 *
 * Side effects: Direct property writes change the node and can affect a list that owns it. No I/O.
 *
 * Example:
 * ```php
 * $first = new \KaririCode\DataStructure\Core\Collection\Node('first');
 * $second = new \KaririCode\DataStructure\Core\Collection\Node('second', $first);
 * $first->next = $second;
 * assert($second->prev === $first && $first->next === $second);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @api
 */
class Node
{
    public function __construct(
        public mixed $data,
        public ?Node $prev = null,
        public ?Node $next = null,
    ) {}
}
