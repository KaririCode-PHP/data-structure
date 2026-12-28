<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Tree;

use KaririCode\DataStructure\Exception\RootReplacementException;

/**
 * Stores a mapping and the links and colour used in a red-black tree.
 *
 * Preconditions: Maintain consistent parent/child links, acyclicity and valid red-black colouring; the node does not balance or validate an arbitrary tree. Replacement requires a parent.
 * Thread-safety: Mutable links and colour; synchronize access and writes.
 *
 * Side effects: Link and colour operations change this node and may change parent or child references; no I/O.
 *
 * Example:
 * ```php
 * $parent = new \KaririCode\DataStructure\Core\Tree\TreeMapNode(2, 'parent');
 * $child = new \KaririCode\DataStructure\Core\Tree\TreeMapNode(1, 'child');
 * $parent->setBlack();
 * $parent->setLeft($child);
 * assert($parent->isBlack() && $child->parent === $parent);
 * ```
 *
 * References: ADR-002 (the structures lane); SECURITY.md (caller boundary).
 *
 * @category  Data Structures
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 * @see       https://kariricode.org/
 * @api
 */
class TreeMapNode
{
    public const bool RED = true;
    public const bool BLACK = false;

    public function __construct(
        public mixed $key,
        public mixed $value,
        public bool $color = self::RED,
        public ?TreeMapNode $left = null,
        public ?TreeMapNode $right = null,
        public ?TreeMapNode $parent = null,
    ) {}

    public function isRed(): bool
    {
        return self::RED === $this->color;
    }

    public function isBlack(): bool
    {
        return self::BLACK === $this->color;
    }

    public function setRed(): void
    {
        $this->color = self::RED;
    }

    public function setBlack(): void
    {
        $this->color = self::BLACK;
    }

    public function setLeft(?TreeMapNode $node): void
    {
        $this->left = $node;
        if (null !== $node) {
            $node->parent = $this;
        }
    }

    public function setRight(?TreeMapNode $node): void
    {
        $this->right = $node;
        if (null !== $node) {
            $node->parent = $this;
        }
    }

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

    public function replaceWith(TreeMapNode $replacement): void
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
