<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Stack;

use KaririCode\DataStructure\Core\Stack\ArrayStack;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArrayStackTest extends TestCase
{
    #[Test]
    public function pushAddsElementToStack(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $this->assertSame(1, $stack->peek());
    }

    #[Test]
    public function popRemovesElementFromStack(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $stack->push(2);
        $this->assertSame(2, $stack->pop());
        $this->assertSame(1, $stack->peek());
    }

    #[Test]
    public function popFromEmptyStackReturnsNull(): void
    {
        $stack = new ArrayStack();
        $this->assertNull($stack->pop());
    }

    #[Test]
    public function peekReturnsElementFromTopWithoutRemovingIt(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $this->assertSame(1, $stack->peek());
        $this->assertSame(1, $stack->peek());
    }

    #[Test]
    public function peekFromEmptyStackReturnsNull(): void
    {
        $stack = new ArrayStack();
        $this->assertNull($stack->peek());
    }

    #[Test]
    public function isEmptyReturnsTrueIfStackIsEmpty(): void
    {
        $stack = new ArrayStack();
        $this->assertTrue($stack->isEmpty());
        $stack->push(1);
        $this->assertFalse($stack->isEmpty());
    }

    #[Test]
    public function sizeReturnsNumberOfElementsInStack(): void
    {
        $stack = new ArrayStack();
        $this->assertSame(0, $stack->size());
        $stack->push(1);
        $stack->push(2);
        $this->assertSame(2, $stack->size());
    }

    #[Test]
    public function clearRemovesAllElementsFromStack(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $stack->push(2);
        $stack->clear();
        $this->assertTrue($stack->isEmpty());
    }

    #[Test]
    public function getItemsReturnsAllElementsInStack(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $stack->push(2);
        $this->assertSame([2, 1], $stack->getItems());
    }

    #[Test]
    public function stackWithVariousDataTypes(): void
    {
        $stack = new ArrayStack();
        $stack->push(123);
        $stack->push('string');
        $stack->push([1, 2, 3]);
        $stack->push(new \stdClass());

        $this->assertInstanceOf(\stdClass::class, $stack->pop());
        $this->assertSame([1, 2, 3], $stack->pop());
        $this->assertSame('string', $stack->pop());
        $this->assertSame(123, $stack->pop());
    }

    #[Test]
    public function stackBehaviorAfterMixedOperations(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $stack->push(2);
        $stack->pop();
        $stack->push(3);
        $stack->clear();
        $stack->push(4);
        $stack->push(5);

        $this->assertSame(5, $stack->pop());
        $this->assertSame(4, $stack->peek());
    }

    #[Test]
    public function stackFollowsLifoOrder(): void
    {
        $stack = new ArrayStack();
        $stack->push(1);
        $stack->push(2);
        $stack->push(3);

        $this->assertSame(3, $stack->pop());
        $this->assertSame(2, $stack->pop());
        $this->assertSame(1, $stack->pop());
    }
}
