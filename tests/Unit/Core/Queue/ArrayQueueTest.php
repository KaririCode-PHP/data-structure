<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Queue;

use KaririCode\DataStructure\Core\Queue\ArrayQueue;
use KaririCode\DataStructure\Exception\InvalidCapacityException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArrayQueueTest extends TestCase
{
    private ArrayQueue $queue;

    protected function setUp(): void
    {
        parent::setUp();
        $this->queue = new ArrayQueue();
    }

    #[Test]
    public function addPutsElementsAtTheBack(): void
    {
        $this->queue->add(1);
        $this->queue->add(2);
        $this->queue->add(3);

        $this->assertSame(1, $this->queue->peek());
        $this->assertSame([1, 2, 3], $this->queue->getItems());
    }

    #[Test]
    public function removeFirst(): void
    {
        $this->queue->add(1);
        $this->queue->add(2);
        $this->queue->add(3);

        $this->assertSame(1, $this->queue->removeFirst());
        $this->assertSame(2, $this->queue->peek());
        $this->assertSame([2, 3], $this->queue->getItems());
    }

    #[Test]
    public function enqueueAddsElementToEndOfQueue(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $this->assertSame(1, $queue->peek());
    }

    #[Test]
    public function dequeueRemovesElementFromFrontOfQueue(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $this->assertSame(1, $queue->dequeue());
        $this->assertSame(2, $queue->peek());
    }

    #[Test]
    public function dequeueFromEmptyQueueReturnsNull(): void
    {
        $queue = new ArrayQueue();
        $this->assertNull($queue->dequeue());
    }

    #[Test]
    public function peekReturnsElementFromFrontWithoutRemovingIt(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $this->assertSame(1, $queue->peek());
        $this->assertSame(1, $queue->peek());
    }

    #[Test]
    public function peekFromEmptyQueueReturnsNull(): void
    {
        $queue = new ArrayQueue();
        $this->assertNull($queue->peek());
    }

    #[Test]
    public function isEmptyReturnsTrueIfQueueIsEmpty(): void
    {
        $queue = new ArrayQueue();
        $this->assertTrue($queue->isEmpty());
        $queue->enqueue(1);
        $this->assertFalse($queue->isEmpty());
    }

    #[Test]
    public function sizeReturnsNumberOfElementsInQueue(): void
    {
        $queue = new ArrayQueue();
        $this->assertSame(0, $queue->size());
        $queue->enqueue(1);
        $queue->enqueue(2);
        $this->assertSame(2, $queue->size());
    }

    #[Test]
    public function ensureCapacityDoublesCapacityWhenFull(): void
    {
        $queue = new ArrayQueue(2);
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->enqueue(3); // Should trigger capacity increase
        $this->assertSame(3, $queue->size());
    }

    #[Test]
    public function handlingNullValuesCorrectly(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(null);
        $this->assertSame(null, $queue->dequeue());
    }

    #[Test]
    public function queueWithVariousDataTypes(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(123);
        $queue->enqueue('string');
        $queue->enqueue([1, 2, 3]);
        $queue->enqueue(new \stdClass());

        $this->assertSame(123, $queue->dequeue());
        $this->assertSame('string', $queue->dequeue());
        $this->assertSame([1, 2, 3], $queue->dequeue());
        $this->assertInstanceOf(\stdClass::class, $queue->dequeue());
    }

    #[Test]
    public function queueBehaviorAfterMixedOperations(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->enqueue(3);
        $queue->dequeue();
        $queue->enqueue(4);
        $this->assertSame(2, $queue->dequeue());
        $this->assertSame(3, $queue->dequeue());
        $this->assertSame(4, $queue->peek());
    }

    #[Test]
    public function clearEmptiesTheQueue(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->clear();
        $this->assertTrue($queue->isEmpty());
        $this->assertNull($queue->peek());
        $this->assertNull($queue->dequeue());
    }

    #[Test]
    public function getItemsReturnsAllElementsInCorrectOrder(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->enqueue(3);
        $this->assertSame([1, 2, 3], $queue->getItems());
    }

    #[Test]
    public function removeTakesAnElementOutAndReportsAMissingOne(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->enqueue(3);
        $this->assertTrue($queue->remove(2));
        $this->assertFalse($queue->remove(4));
        $this->assertSame([1, 3], $queue->getItems());
    }

    #[Test]
    public function getItems(): void
    {
        $queue = new ArrayQueue();
        $queue->enqueue(1);
        $queue->enqueue(2);
        $queue->enqueue(3);
        $this->assertSame([1, 2, 3], $queue->getItems());
    }

    // A capacity of 0 used to fail on the first enqueue with a division by
    // zero; it is refused when the queue is built.
    #[Test]
    public function anInitialCapacityBelowOneIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The initial capacity must be at least 1.');

        new ArrayQueue(0);
    }

    #[Test]
    public function aQueueBuiltWithCapacityOneGrows(): void
    {
        $queue = new ArrayQueue(1);
        $queue->enqueue('a');
        $queue->enqueue('b');
        $queue->enqueue('c');

        $this->assertSame(['a', 'b', 'c'], $queue->getItems());
        $this->assertSame('a', $queue->dequeue());
    }

    #[Test]
    public function aCapacityBelowOneIsCarriedByTheFailure(): void
    {
        try {
            new ArrayQueue(initialCapacity: 0);
            self::fail('Expected InvalidCapacityException 5400');
        } catch (InvalidCapacityException $e) {
            self::assertSame(0, $e->capacity);
            self::assertInstanceOf(\InvalidArgumentException::class, $e, 'a catch of the 1.x class keeps working');
        }
    }
}
