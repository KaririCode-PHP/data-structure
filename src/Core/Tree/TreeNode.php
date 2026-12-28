<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Tree;

use KaririCode\DataStructure\Exception\RootReplacementException;

/**
 * Links a key and value into a binary-tree topology.
 *
 * Preconditions: Construct nodes with consistent links; callers maintain acyclicity and detach previous links when necessary. Replacement requires a parent.
 * Thread-safety: Mutable links; callers synchronize access and writes.
 *
 * Side effects: Child assignment, detachment and replacement can modify related nodes; no I/O.
 *
 * Example:
 * ```php
 * $parent = new \KaririCode\DataStructure\Core\Tree\TreeNode(2, 'parent');
 * $child = new \KaririCode\DataStructure\Core\Tree\TreeNode(1, 'child');
 * $parent->setLeft($child);
 * assert($child->parent === $parent && $parent->left === $child);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Data Structures
 * @author    Walmir Silva
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class TreeNode
{
    public function __construct(
        public mixed $key,
        public mixed $value,
        public ?TreeNode $left = null,
        public ?TreeNode $right = null,
        public ?TreeNode $parent = null,
    ) {}

    /**
     * Sets the left child of this node and updates the parent reference of the child node.
     */
    public function setLeft(?TreeNode $node): void
    {
        $this->left = $node;
        if (null !== $node) {
            $node->parent = $this;
        }
    }

    /**
     * Sets the right child of this node and updates the parent reference of the child node.
     */
    public function setRight(?TreeNode $node): void
    {
        $this->right = $node;
        if (null !== $node) {
            $node->parent = $this;
        }
    }

    /**
     * Removes this node from its parent node, detaching it from the tree.
     */
    public function removeFromParent(): void
    {
        if (null !== $this->parent) {
            if ($this === $this->parent->left) {
                $this->parent->left = null;
            } else {
                $this->parent->right = null;
            }
            $this->parent = null;
        }
    }

    /**
     * Replaces this node with the specified replacement node.
     *
     * @param TreeNode $replacement the node that will replace the current node
     *
     * @throws RootReplacementException if this node has no parent
     */
    public function replaceWith(TreeNode $replacement): void
    {
        if (null === $this->parent) {
            throw RootReplacementException::withoutParent();
        }
        if ($this === $this->parent->left) {
            $this->parent->setLeft($replacement);
        } else {
            $this->parent->setRight($replacement);
        }
    }
}
