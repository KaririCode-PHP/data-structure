<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core;

use KaririCode\Contract\DataStructure\Structural\Collection;
use KaririCode\DataStructure\Core\Collection\ArrayList;
use KaririCode\DataStructure\Core\Collection\LinkedList;
use KaririCode\DataStructure\Core\Map\TreeMap;
use KaririCode\DataStructure\Core\Queue\ArrayDeque;
use KaririCode\DataStructure\Core\Queue\ArrayQueue;
use KaririCode\DataStructure\Core\Queue\CircularArrayQueue;
use KaririCode\DataStructure\Core\Set\TreeSet;
use KaririCode\DataStructure\Core\Stack\ArrayStack;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * items() and its deprecated name getItems(), with Contract 2.x, which
 * declares getItems(), and with Contract 3.0, which declares items().
 */
#[CoversClass(ArrayDeque::class)]
#[CoversClass(ArrayList::class)]
#[CoversClass(ArrayQueue::class)]
#[CoversClass(ArrayStack::class)]
#[CoversClass(CircularArrayQueue::class)]
#[CoversClass(LinkedList::class)]
#[CoversClass(TreeMap::class)]
#[CoversClass(TreeSet::class)]
final class ItemsTest extends TestCase
{
    /**
     * @param array<array-key, mixed> $expected
     */
    #[Test]
    #[DataProvider('structures')]
    public function theDeprecatedNameGivesTheSameItems(ArrayDeque|ArrayList|ArrayQueue|ArrayStack|LinkedList|TreeMap|TreeSet $structure, array $expected): void
    {
        self::assertSame($expected, $structure->items());
        self::assertSame($expected, $structure->getItems());
    }

    /**
     * @return iterable<string, array{object, array<array-key, mixed>}>
     */
    public static function structures(): iterable
    {
        foreach ([new ArrayList(), new LinkedList()] as $list) {
            $list->add('b');
            $list->add('a');

            yield $list::class => [$list, ['b', 'a']];
        }

        foreach ([new ArrayQueue(), new ArrayDeque()] as $queue) {
            $queue->enqueue('b');
            $queue->enqueue('a');

            yield $queue::class => [$queue, ['b', 'a']];
        }

        $stack = new ArrayStack();
        $stack->push('b');
        $stack->push('a');

        yield ArrayStack::class => [$stack, ['a', 'b']];

        $set = new TreeSet();
        $set->add('b');
        $set->add('a');

        yield TreeSet::class => [$set, ['a', 'b']];

        $map = new TreeMap();
        $map->put('b', 1);
        $map->put('a', 2);

        yield TreeMap::class => [$map, ['a' => 2, 'b' => 1]];
    }

    #[Test]
    #[DataProvider('lists')]
    public function addAllReadsACollectionThatHasOnlyTheNameOfTheInstalledContract(ArrayList|LinkedList $list): void
    {
        $other = self::createStub(Collection::class);
        $other->method(method_exists(Collection::class, 'items') ? 'items' : 'getItems')->willReturn(['b', 'a']);

        $list->addAll($other);

        self::assertSame(['b', 'a'], $list->items());
    }

    /**
     * Contract 2.x cannot type a collection without getItems(), so the test
     * calls the step of addAll() that reads the other collection.
     */
    #[Test]
    #[DataProvider('lists')]
    public function aCollectionOfContract3IsReadThroughItems(ArrayList|LinkedList $list): void
    {
        $other = new class () {
            /**
             * @return list<string>
             */
            public function items(): array
            {
                return ['b', 'a'];
            }

            private function getItems(): never
            {
                throw new \LogicException('not a query of the collection');
            }
        };

        self::assertSame(['b', 'a'], new \ReflectionMethod($list, 'elementsOf')->invoke($list, $other));
    }

    #[Test]
    public function addAllKeepsTheItemsOfASubclassThatOverridesTheDeprecatedName(): void
    {
        $other = new class () extends ArrayList {
            #[\Override]
            public function getItems(): array
            {
                return ['overridden'];
            }
        };
        $other->add('a');
        $list = new LinkedList();

        $list->addAll($other);

        self::assertSame(['overridden'], $list->items());
    }

    /**
     * @return iterable<string, array{ArrayList|LinkedList}>
     */
    public static function lists(): iterable
    {
        yield ArrayList::class => [new ArrayList()];
        yield LinkedList::class => [new LinkedList()];
    }
}
