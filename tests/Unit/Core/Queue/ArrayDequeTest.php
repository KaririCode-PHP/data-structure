<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Queue;

use KaririCode\DataStructure\Core\Queue\ArrayDeque;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArrayDequeTest extends TestCase
{
    // Teste adicionar elementos com add
    #[Test]
    public function addAddsElementToEndOfDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->add(1);
        $deque->add(2);
        $deque->add(3);

        $this->assertSame(1, $deque->peek());
        $this->assertSame([1, 2, 3], $deque->getItems());
    }

    #[Test]
    public function enqueueAddsElementToEndOfDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $this->assertSame(1, $deque->peek());
    }

    #[Test]
    public function dequeueRemovesElementFromFrontOfDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $this->assertSame(1, $deque->dequeue());
        $this->assertSame(2, $deque->peek());
    }

    #[Test]
    public function dequeueFromEmptyDequeReturnsNull(): void
    {
        $deque = new ArrayDeque();
        $this->assertNull($deque->dequeue());
    }

    #[Test]
    public function peekReturnsElementFromFrontWithoutRemovingIt(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $this->assertSame(1, $deque->peek());
        $this->assertSame(1, $deque->peek());
    }

    #[Test]
    public function peekFromEmptyDequeReturnsNull(): void
    {
        $deque = new ArrayDeque();
        $this->assertNull($deque->peek());
    }

    #[Test]
    public function addFirstAddsElementToFrontOfDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->addFirst(2);
        $this->assertSame(2, $deque->peek());
    }

    #[Test]
    public function removeLastRemovesElementFromEndOfDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $this->assertSame(2, $deque->removeLast());
        $this->assertSame(1, $deque->peekLast());
    }

    #[Test]
    public function removeLastFromEmptyDequeReturnsNull(): void
    {
        $deque = new ArrayDeque();
        $this->assertNull($deque->removeLast());
    }

    #[Test]
    public function peekLastReturnsElementFromEndWithoutRemovingIt(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $this->assertSame(2, $deque->peekLast());
        $this->assertSame(2, $deque->peekLast());
    }

    #[Test]
    public function peekLastFromEmptyDequeReturnsNull(): void
    {
        $deque = new ArrayDeque();
        $this->assertNull($deque->peekLast());
    }

    #[Test]
    public function isEmptyReturnsTrueIfDequeIsEmpty(): void
    {
        $deque = new ArrayDeque();
        $this->assertTrue($deque->isEmpty());
        $deque->enqueue(1);
        $this->assertFalse($deque->isEmpty());
    }

    #[Test]
    public function sizeReturnsNumberOfElementsInDeque(): void
    {
        $deque = new ArrayDeque();
        $this->assertSame(0, $deque->size());
        $deque->enqueue(1);
        $deque->enqueue(2);
        $this->assertSame(2, $deque->size());
    }

    #[Test]
    public function ensureCapacityDoublesCapacityWhenFull(): void
    {
        $deque = new ArrayDeque(2);
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3); // Should trigger capacity increase
        $this->assertSame(3, $deque->size());
    }

    #[Test]
    public function handlingNullValuesCorrectly(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(null);
        $this->assertSame(null, $deque->dequeue());
    }

    #[Test]
    public function circularBehavior(): void
    {
        $deque = new ArrayDeque(3);
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3);
        $deque->dequeue();
        $deque->enqueue(4);
        $this->assertSame(2, $deque->dequeue());
        $this->assertSame(3, $deque->dequeue());
        $this->assertSame(4, $deque->dequeue());
    }

    #[Test]
    public function dequeWithVariousDataTypes(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(123);
        $deque->enqueue('string');
        $deque->enqueue([1, 2, 3]);
        $deque->enqueue(new \stdClass());

        $this->assertSame(123, $deque->dequeue());
        $this->assertSame('string', $deque->dequeue());
        $this->assertSame([1, 2, 3], $deque->dequeue());
        $this->assertInstanceOf(\stdClass::class, $deque->dequeue());
    }

    #[Test]
    public function dequeBehaviorAfterMixedOperations(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->addFirst(0);
        $deque->removeLast();
        $deque->enqueue(3);
        $this->assertSame(0, $deque->dequeue());
        $this->assertSame(1, $deque->dequeue());
        $this->assertSame(3, $deque->peekLast());
    }

    #[Test]
    public function ensureCapacityExpandsDuringAddFirstOperations(): void
    {
        $deque = new ArrayDeque(2);
        $deque->addFirst(1);
        $deque->addFirst(2);
        $deque->addFirst(3); // Should trigger capacity increase
        $this->assertSame(3, $deque->size());
        $this->assertSame(3, $deque->peek());
        $this->assertSame(1, $deque->peekLast());
    }

    #[Test]
    public function ensureCapacityExpandsDuringRemoveLastOperations(): void
    {
        $deque = new ArrayDeque(2);
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3); // Should trigger capacity increase
        $deque->removeLast();
        $deque->removeLast();
        $this->assertSame(1, $deque->size());
        $this->assertSame(1, $deque->peek());
    }

    #[Test]
    public function mixedOperations(): void
    {
        $deque = new ArrayDeque();
        $deque->addFirst(1);
        $deque->enqueue(2);
        $deque->addFirst(0);
        $this->assertSame(0, $deque->dequeue());
        $this->assertSame(1, $deque->dequeue());
        $this->assertSame(2, $deque->removeLast());
        $deque->enqueue(3);
        $deque->addFirst(4);
        $this->assertSame(4, $deque->peek());
        $this->assertSame(3, $deque->peekLast());
    }

    #[Test]
    public function clearEmptiesTheDeque(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->clear();
        $this->assertTrue($deque->isEmpty());
        $this->assertNull($deque->peek());
        $this->assertNull($deque->peekLast());
        $this->assertNull($deque->dequeue());
        $this->assertNull($deque->removeLast());
    }

    #[Test]
    public function getItemsReturnsAllElementsInCorrectOrder(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3);
        $this->assertSame([1, 2, 3], $deque->getItems());
    }

    #[Test]
    public function removeTakesAnElementOutAndReportsAMissingOne(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3);
        $this->assertTrue($deque->remove(2));
        $this->assertFalse($deque->remove(4));
        $this->assertSame([1, 3], $deque->getItems());
    }

    #[Test]
    public function getItems(): void
    {
        $deque = new ArrayDeque();
        $deque->enqueue(1);
        $deque->enqueue(2);
        $deque->enqueue(3);
        $this->assertSame([1, 2, 3], $deque->getItems());
    }
}
