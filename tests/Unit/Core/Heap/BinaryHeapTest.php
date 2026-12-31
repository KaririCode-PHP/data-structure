<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests;

use KaririCode\Contract\DataStructure\Behavioral\Comparable;
use KaririCode\DataStructure\Core\Heap\BinaryHeap;
use KaririCode\DataStructure\Exception\DsCode;
use KaririCode\DataStructure\Exception\InvalidHeapTypeException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BinaryHeapTest extends TestCase
{
    #[Test]
    public function reviewPreservesHeapAfterComparisonFailure(): void
    {
        foreach (['poll', 'remove'] as $method) {
            $heap = new BinaryHeap();
            $switch = (object) ['fail' => false];
            $items = [];
            foreach ([1, 2, 3, 4] as $n) {
                $item = new class ($n, $switch) implements Comparable {
                    public function __construct(public int $n, private \stdClass $switch) {}

                    public function compareTo(mixed $other): int
                    {
                        if ($this->switch->fail || ! $other instanceof self) {
                            throw new \LogicException();
                        }

                        return $this->n <=> $other->n;
                    }
                };
                $items[] = $item;
                $heap->add($item);
            }
            $switch->fail = true;

            try {
                $method === 'poll' ? $heap->poll() : $heap->remove($items[0]);
                self::fail('Expected comparison to throw');
            } catch (\LogicException) {
                $switch->fail = false;
            }
            self::assertSame(4, $heap->size());
            foreach ($items as $item) {
                self::assertSame($item, $heap->poll());
            }
        }
    }

    #[Test]
    public function theSmallestElementAddedComesFirst(): void
    {
        $heap = new BinaryHeap();
        $heap->add(3);
        $heap->add(1);
        $heap->add(2);

        $this->assertSame(1, $heap->peek());
    }

    #[Test]
    public function pollTakesTheElementsInOrderThenNull(): void
    {
        $heap = new BinaryHeap();
        $heap->add(3);
        $heap->add(1);
        $heap->add(2);

        $this->assertSame(1, $heap->poll());
        $this->assertSame(2, $heap->poll());
        $this->assertSame(3, $heap->poll());
        $this->assertNull($heap->poll());
    }

    #[Test]
    public function heapifyDown(): void
    {
        $heap = new BinaryHeap();
        $heap->add(5);
        $heap->add(3);
        $heap->add(8);
        $heap->add(1);
        $heap->add(6);

        $this->assertSame(1, $heap->poll());
        $this->assertSame(3, $heap->poll());
        $this->assertSame(5, $heap->poll());
        $this->assertSame(6, $heap->poll());
        $this->assertSame(8, $heap->poll());
    }

    #[Test]
    public function heapifyDownComplex(): void
    {
        $heap = new BinaryHeap();
        $heap->add(10);
        $heap->add(15);
        $heap->add(20);
        $heap->add(17);
        $heap->add(25);

        $this->assertSame(10, $heap->poll());
        $this->assertSame(15, $heap->poll());
        $this->assertSame(17, $heap->poll());
        $this->assertSame(20, $heap->poll());
        $this->assertSame(25, $heap->poll());
    }

    #[Test]
    public function aMinHeapAndAMaxHeapOrderOppositeWays(): void
    {
        $minHeap = new BinaryHeap('min');
        $minHeap->add(10);
        $minHeap->add(5);
        $minHeap->add(20);
        $this->assertSame(5, $minHeap->poll());
        $this->assertSame(10, $minHeap->poll());
        $this->assertSame(20, $minHeap->poll());

        $maxHeap = new BinaryHeap('max');
        $maxHeap->add(10);
        $maxHeap->add(5);
        $maxHeap->add(20);
        $this->assertSame(20, $maxHeap->poll());
        $this->assertSame(10, $maxHeap->poll());
        $this->assertSame(5, $maxHeap->poll());
    }

    #[Test]
    public function removeTakesAnElementOutAndReportsAMissingOne(): void
    {
        $heap = new BinaryHeap();
        $heap->add(3);
        $heap->add(1);
        $heap->add(2);

        $this->assertTrue($heap->remove(1));
        $this->assertFalse($heap->remove(4));
        $this->assertSame(2, $heap->peek());
    }

    #[Test]
    public function peekShowsTheFirstElementWithoutTakingIt(): void
    {
        $heap = new BinaryHeap();
        $this->assertNull($heap->peek());

        $heap->add(3);
        $this->assertSame(3, $heap->peek());

        $heap->add(1);
        $this->assertSame(1, $heap->peek());
    }

    #[Test]
    public function checksSize(): void
    {
        $heap = new BinaryHeap();
        $this->assertSame(0, $heap->size());

        $heap->add(3);
        $this->assertSame(1, $heap->size());

        $heap->add(1);
        $heap->add(2);
        $this->assertSame(3, $heap->size());

        $heap->poll();
        $this->assertSame(2, $heap->size());
    }

    #[Test]
    public function isEmptyTellsAnEmptyHeapFromAFilledOne(): void
    {
        $heap = new BinaryHeap();
        $this->assertTrue($heap->isEmpty());

        $heap->add(3);
        $this->assertFalse($heap->isEmpty());

        $heap->poll();
        $this->assertTrue($heap->isEmpty());
    }

    #[Test]
    #[Group('fail-closed')]
    public function insertKeepsTheOrderAndRefusesAnIndexOutOfRange(): void
    {
        $heap = new BinaryHeap();
        $heap->add(3);
        $heap->add(1);
        $heap->add(2);

        $heap->insert(1, 0);
        $this->assertSame(0, $heap->peek());

        $this->expectException(\OutOfRangeException::class);
        $heap->insert(-1, 4);
    }

    // insert() adds, at any index the heap holds and at its end: nothing is replaced.
    #[Test]
    public function insertKeepsEveryElementAtAnyIndex(): void
    {
        $elements = [10, 20, 30, 40, 50, 60, 70];

        foreach (['min', 'max'] as $type) {
            foreach (range(0, \count($elements)) as $index) {
                foreach ([5, 35, 75] as $inserted) {
                    $heap = new BinaryHeap($type);
                    foreach ($elements as $element) {
                        $heap->add($element);
                    }

                    $heap->insert($index, $inserted);

                    $expected = [...$elements, $inserted];
                    'min' === $type ? sort($expected) : rsort($expected);
                    $this->assertSame(\count($expected), $heap->size());
                    $this->assertSame($expected, $this->pollAll($heap), "insert($index, $inserted) into a $type-heap");
                }
            }
        }
    }

    #[Test]
    public function insertKeepsANullElementItDisplaces(): void
    {
        $heap = new BinaryHeap();
        $heap->add(null);

        $heap->insert(0, 5);

        $this->assertSame(2, $heap->size());
        $this->assertSame([null, 5], $this->pollAll($heap));
    }

    #[Test]
    public function insertLeavesTheHeapUnchangedWhenAComparisonFails(): void
    {
        foreach (range(0, 3) as $index) {
            $fails = false;
            $elements = [];
            foreach ([1, 2, 3, 9] as $number) {
                $elements[$number] = $this->createStub(Comparable::class);
                $elements[$number]->method('compareTo')->willReturnCallback(
                    static function (mixed $other) use (&$fails, &$elements, $number): int {
                        return $fails ? throw new \DomainException('no order') : $number <=> array_search($other, $elements, true);
                    },
                );
            }
            $heap = new BinaryHeap();
            $heap->add($elements[1]);
            $heap->add($elements[2]);
            $heap->add($elements[3]);

            $fails = true;

            try {
                $heap->insert($index, $elements[9]);
                $this->fail('the comparison fails');
            } catch (\DomainException) {
                $fails = false;
            }

            $this->assertSame([$elements[1], $elements[2], $elements[3]], $this->pollAll($heap), "insert($index)");
        }
    }

    #[Test]
    #[Group('fail-closed')]
    #[DataProvider('invalidTypes')]
    public function rejectsUnsupportedHeapTypes(string $type): void
    {
        try {
            new BinaryHeap($type);
            self::fail('Unsupported type was accepted');
        } catch (InvalidHeapTypeException $failure) {
            self::assertSame(DsCode::InvalidHeapType, $failure->errorCode);
            self::assertSame("[DS_5405] The heap type must be 'min' or 'max'.", $failure->getMessage());
        }
    }

    /** @return iterable<string, array{string}> */
    public static function invalidTypes(): iterable
    {
        yield 'empty' => [''];
        yield 'uppercase' => ['MAX'];
        yield 'unknown' => ['median'];
        yield 'whitespace' => ['min '];
    }

    /** @return iterable<string, array{string, string}> */
    public static function comparisonCases(): iterable
    {
        foreach (['min', 'max'] as $type) {
            foreach (['add', 'insert', 'poll', 'down', 'up'] as $operation) {
                yield "$type-$operation" => [$type, $operation];
            }
        }
    }

    #[Test]
    #[DataProvider('comparisonCases')]
    public function everyComparisonFailureLeavesTheHeapUnchanged(string $type, string $operation): void
    {
        // Measure the successful operation first, then fail each comparison
        // individually on a fresh heap; include both removal directions.
        $count = $this->exerciseComparisonFailure($type, $operation, 0);
        self::assertGreaterThan(0, $count);
        for ($failAt = 1; $failAt <= $count; ++$failAt) {
            $this->exerciseComparisonFailure($type, $operation, $failAt);
        }
    }

    private function exerciseComparisonFailure(string $type, string $operation, int $failAt): int
    {
        $count = 0;
        $armed = false;
        $cause = new \DomainException('comparison failed');
        $items = [];
        $heap = new BinaryHeap($type);
        $sign = 'min' === $type ? 1 : -1;
        foreach ([1, 8, 2, 9, 10, 3, 4, 0] as $rank) {
            $item = $this->createStub(Comparable::class);
            $item->method('compareTo')->willReturnCallback(
                static function (mixed $other) use (&$count, &$armed, &$items, $rank, $sign, $failAt, $cause): int {
                    if ($armed && ++$count === $failAt) {
                        throw $cause;
                    }

                    return $sign * ($rank <=> array_search($other, $items, true));
                },
            );
            $items[$rank] = $item;
            if (0 !== $rank) {
                $heap->add($item);
            }
        }
        $storage = new \ReflectionProperty(BinaryHeap::class, 'heap');
        $before = $storage->getValue($heap);
        $armed = true;

        try {
            match ($operation) {
                'add' => $heap->add($items[0]),
                'insert' => $heap->insert(3, $items[0]),
                'poll' => $heap->poll(),
                'down' => $heap->remove($items[2]),
                default => $heap->remove($items[9]),
            };
            self::assertSame(0, $failAt, 'Expected a comparator exception');
        } catch (\DomainException $failure) {
            self::assertSame($cause, $failure);
            self::assertSame($failAt, $count);
            self::assertSame($before, $storage->getValue($heap));
            $armed = false;
            self::assertSame(7, $heap->size());
            self::assertSame($items[1], $heap->peek());
            self::assertSame([$items[1], $items[2], $items[3], $items[4], $items[8], $items[9], $items[10]], $this->pollAll($heap));
        }

        return $count;
    }

    #[Test]
    public function comparableElements(): void
    {
        $element1 = $this->createStub(Comparable::class);
        $element2 = $this->createStub(Comparable::class);
        $element3 = $this->createStub(Comparable::class);

        $element1->method('compareTo')->willReturn(1);
        $element2->method('compareTo')->willReturn(0);
        $element3->method('compareTo')->willReturn(-1);

        $heap = new BinaryHeap('max');
        $heap->add($element1);
        $heap->add($element2);
        $heap->add($element3);

        $this->assertSame($element1, $heap->peek());
    }

    #[Test]
    public function heapifyDownWithRightChildComparison(): void
    {
        $heap = new BinaryHeap();
        $heap->add(10);
        $heap->add(15);
        $heap->add(20);
        $heap->add(17);
        $heap->add(8);
        $heap->add(25);

        $this->assertSame(8, $heap->poll());
        $this->assertSame(10, $heap->poll());
        $this->assertSame(15, $heap->poll());
        $this->assertSame(17, $heap->poll());
        $this->assertSame(20, $heap->poll());
        $this->assertSame(25, $heap->poll());
    }

    #[Test]
    public function compareWithMinType(): void
    {
        $heap = new BinaryHeap('min');

        $element1 = $this->createStub(Comparable::class);
        $element2 = $this->createStub(Comparable::class);

        $element1->method('compareTo')->willReturn(1);
        $element2->method('compareTo')->willReturn(-1);

        $reflection = new \ReflectionClass($heap);
        $method = $reflection->getMethod('compare');

        $result1 = $method->invokeArgs($heap, [$element1, $element2]);
        $result2 = $method->invokeArgs($heap, [$element2, $element1]);

        $this->assertFalse($result1);
        $this->assertTrue($result2);
    }

    #[Test]
    public function compareWithMaxType(): void
    {
        $heap = new BinaryHeap('max');

        $element1 = $this->createStub(Comparable::class);
        $element2 = $this->createStub(Comparable::class);

        $element1->method('compareTo')->willReturn(1);
        $element2->method('compareTo')->willReturn(-1);

        $reflection = new \ReflectionClass($heap);
        $method = $reflection->getMethod('compare');

        $result1 = $method->invokeArgs($heap, [$element1, $element2]);
        $result2 = $method->invokeArgs($heap, [$element2, $element1]);

        $this->assertTrue($result1);
        $this->assertFalse($result2);
    }

    /**
     * @return list<mixed>
     */
    private function pollAll(BinaryHeap $heap): array
    {
        $elements = [];
        while (! $heap->isEmpty()) {
            $elements[] = $heap->poll();
        }

        return $elements;
    }
}
