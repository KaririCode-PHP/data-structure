<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Tree;

use KaririCode\DataStructure\Core\Tree\TreeMapNode;
use KaririCode\DataStructure\Exception\RootReplacementException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TreeMapNodeTest extends TestCase
{
    private TreeMapNode $node;

    protected function setUp(): void
    {
        parent::setUp();
        $this->node = new TreeMapNode(10, 'ten');
    }

    #[Test]
    public function nodeInitialization(): void
    {
        $this->assertSame(10, $this->node->key);
        $this->assertSame('ten', $this->node->value);
        $this->assertTrue($this->node->isRed());
        $this->assertNull($this->node->left);
        $this->assertNull($this->node->right);
        $this->assertNull($this->node->parent);
    }

    #[Test]
    public function setRed(): void
    {
        $this->node->setRed();
        $this->assertTrue($this->node->isRed());
    }

    #[Test]
    public function setBlack(): void
    {
        $this->node->setBlack();
        $this->assertTrue($this->node->isBlack());
    }

    #[Test]
    public function setLeft(): void
    {
        $leftChild = new TreeMapNode(5, 'five');
        $this->node->setLeft($leftChild);
        $this->assertSame($leftChild, $this->node->left);
        $this->assertSame($this->node, $leftChild->parent);
    }

    #[Test]
    public function setRight(): void
    {
        $rightChild = new TreeMapNode(15, 'fifteen');
        $this->node->setRight($rightChild);
        $this->assertSame($rightChild, $this->node->right);
        $this->assertSame($this->node, $rightChild->parent);
    }

    #[Test]
    public function removeFromParent(): void
    {
        $parent = new TreeMapNode(20, 'twenty');
        $this->node->parent = $parent;
        $parent->left = $this->node;

        $this->node->removeFromParent();

        $this->assertNull($this->node->parent);
        $this->assertNull($parent->left);
    }

    #[Test]
    public function replaceWith(): void
    {
        $parent = new TreeMapNode(20, 'twenty');
        $this->node->parent = $parent;
        $parent->left = $this->node;

        $replacement = new TreeMapNode(30, 'thirty');
        $this->node->replaceWith($replacement);

        $this->assertSame($replacement, $parent->left);
        $this->assertSame($parent, $replacement->parent);
    }

    #[Test]
    public function replaceRootNodeThrowsException(): void
    {
        $this->expectException(RootReplacementException::class);
        $this->expectExceptionCode(5404);
        $this->expectExceptionMessage('A node without a parent cannot be replaced');

        $replacement = new TreeMapNode(30, 'thirty');
        $this->node->replaceWith($replacement);
    }
}
