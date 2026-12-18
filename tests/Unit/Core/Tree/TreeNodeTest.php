<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Tree;

use KaririCode\DataStructure\Core\Tree\TreeNode;
use KaririCode\DataStructure\Exception\RootReplacementException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TreeNodeTest extends TestCase
{
    #[Test]
    public function createNode(): void
    {
        $node = new TreeNode(1, 'valor1');

        $this->assertSame(1, $node->key);
        $this->assertSame('valor1', $node->value);
        $this->assertNull($node->left);
        $this->assertNull($node->right);
        $this->assertNull($node->parent);
    }

    #[Test]
    public function setLeftChild(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');

        $parent->setLeft($child);

        $this->assertSame($child, $parent->left);
        $this->assertSame($parent, $child->parent);
    }

    #[Test]
    public function setRightChild(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');

        $parent->setRight($child);

        $this->assertSame($child, $parent->right);
        $this->assertSame($parent, $child->parent);
    }

    #[Test]
    public function removeFromParent(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');

        $parent->setLeft($child);
        $child->removeFromParent();

        $this->assertNull($parent->left);
        $this->assertNull($child->parent);
    }

    #[Test]
    public function replaceWith(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');
        $replacement = new TreeNode(3, 'replacement');

        $parent->setLeft($child);
        $child->replaceWith($replacement);

        $this->assertSame($replacement, $parent->left);
        $this->assertSame($parent, $replacement->parent);
    }

    #[Test]
    public function setRightAndLeftTogether(): void
    {
        $parent = new TreeNode(1, 'parent');
        $leftChild = new TreeNode(2, 'left');
        $rightChild = new TreeNode(3, 'right');

        $parent->setLeft($leftChild);
        $parent->setRight($rightChild);

        $this->assertSame($leftChild, $parent->left);
        $this->assertSame($rightChild, $parent->right);
        $this->assertSame($parent, $leftChild->parent);
        $this->assertSame($parent, $rightChild->parent);
    }

    #[Test]
    public function replaceWithThrowsExceptionWhenNodeIsRoot(): void
    {
        $this->expectException(RootReplacementException::class);
        $this->expectExceptionCode(5404);
        $this->expectExceptionMessage('A node without a parent cannot be replaced');

        $root = new TreeNode(1, 'root');
        $replacement = new TreeNode(2, 'replacement');

        $root->replaceWith($replacement);
    }

    #[Test]
    public function removeFromParentRightChild(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');

        $parent->setRight($child);
        $child->removeFromParent();

        $this->assertNull($parent->right);
        $this->assertNull($child->parent);
    }

    #[Test]
    public function replaceWithRightChild(): void
    {
        $parent = new TreeNode(1, 'parent');
        $child = new TreeNode(2, 'child');
        $replacement = new TreeNode(3, 'replacement');

        $parent->setRight($child);
        $child->replaceWith($replacement);

        $this->assertSame($replacement, $parent->right);
        $this->assertSame($parent, $replacement->parent);
    }
}
