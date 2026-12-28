<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Set;

use KaririCode\DataStructure\Core\Set\TreeSet;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TreeSetTest extends TestCase
{
    private TreeSet $set;

    protected function setUp(): void
    {
        parent::setUp();
        $this->set = new TreeSet();
    }

    #[Test]
    public function addElement(): void
    {
        $this->set->add(1);
        $this->assertTrue($this->set->contains(1));
        $this->set->add(1); // Duplicate element
        $this->assertEquals(1, $this->set->size()); // Size should still be 1
    }

    #[Test]
    public function removeElement(): void
    {
        $this->set->add(1);
        $this->assertTrue($this->set->remove(1));
        $this->assertFalse($this->set->contains(1));
        $this->assertFalse($this->set->remove(1)); // Removing non-existing element
    }

    #[Test]
    public function containsElement(): void
    {
        $this->set->add(1);
        $this->assertTrue($this->set->contains(1));
        $this->assertFalse($this->set->contains(2)); // Non-existing element
    }

    #[Test]
    public function clearSet(): void
    {
        $this->set->add(1);
        $this->set->add(2);
        $this->set->clear();
        $this->assertTrue($this->set->size() <= 0);
    }

    #[Test]
    public function sizeOfSet(): void
    {
        $this->assertSame(0, $this->set->size());
        $this->set->add(1);
        $this->assertSame(1, $this->set->size());
    }

    #[Test]
    public function toArray(): void
    {
        $this->set->add(1);
        $this->set->add(2);
        $this->assertSame([1, 2], $this->set->getItems());
    }

    #[Test]
    public function setWithVariousDataTypes(): void
    {
        $obj = new \stdClass();

        $this->set->add(123);
        $this->set->add('string');
        $this->set->add([1, 2, 3]);
        $this->set->add($obj);

        $this->assertTrue($this->set->contains(123));
        $this->assertTrue($this->set->contains('string'));
        $this->assertTrue($this->set->contains([1, 2, 3]));
        $this->assertTrue($this->set->contains($obj));
    }

    #[Test]
    public function setBehaviorAfterMixedOperations(): void
    {
        $this->set->add(1);
        $this->set->add(2);
        $this->set->remove(1);
        $this->set->add(3);
        $this->set->clear();
        $this->set->add(4);

        $this->assertFalse($this->set->contains(1));
        $this->assertFalse($this->set->contains(2));
        $this->assertFalse($this->set->contains(3));
        $this->assertTrue($this->set->contains(4));
    }

    #[Test]
    public function largeDataSet(): void
    {
        $data = range(1, 1000);
        foreach ($data as $element) {
            $this->set->add($element);
        }

        $this->assertSame(1000, $this->set->size());

        foreach ($data as $element) {
            $this->assertTrue($this->set->contains($element));
        }

        foreach ($data as $element) {
            $this->set->remove($element);
        }

        $this->assertTrue($this->set->size() <= 0);
    }

    #[Test]
    public function unionHoldsTheElementsOfBothSets(): void
    {
        $set1 = new TreeSet();
        $set2 = new TreeSet();

        $set1->add(1);
        $set1->add(2);

        $set2->add(2);
        $set2->add(3);

        $resultSet = $set1->union($set2);

        $this->assertTrue($resultSet->contains(1));
        $this->assertTrue($resultSet->contains(2));
        $this->assertTrue($resultSet->contains(3));
    }

    #[Test]
    public function intersectionHoldsTheElementsBothSetsShare(): void
    {
        $set1 = new TreeSet();
        $set2 = new TreeSet();

        $set1->add(1);
        $set1->add(2);
        $set1->add(3);

        $set2->add(2);
        $set2->add(3);
        $set2->add(4);

        $resultSet = $set1->intersection($set2);

        $this->assertFalse($resultSet->contains(1));
        $this->assertTrue($resultSet->contains(2));
        $this->assertTrue($resultSet->contains(3));
        $this->assertFalse($resultSet->contains(4));
    }

    #[Test]
    public function differenceHoldsTheElementsOnlyTheFirstSetHas(): void
    {
        $set1 = new TreeSet();
        $set2 = new TreeSet();

        $set1->add(1);
        $set1->add(2);
        $set1->add(3);

        $set2->add(2);
        $set2->add(3);
        $set2->add(4);

        $resultSet = $set1->difference($set2);

        $this->assertTrue($resultSet->contains(1));
        $this->assertFalse($resultSet->contains(2));
        $this->assertFalse($resultSet->contains(3));
        $this->assertFalse($resultSet->contains(4));
    }

    #[Test]
    public function findReturnsAnElementTheSetHoldsOrNull(): void
    {
        $this->set->add(1);
        $this->set->add(2);
        $this->assertSame(1, $this->set->find(1));
        $this->assertNull($this->set->find(3)); // Non-existing element
    }

    // The set operations take the contract's parameter name.
    #[Test]
    public function setOperationsAcceptTheContractParameterName(): void
    {
        $this->set->add(1);
        $this->set->add(2);
        $other = new TreeSet();
        $other->add(2);
        $other->add(3);

        $this->assertSame([1, 2, 3], $this->set->union(other: $other)->getItems());
        $this->assertSame([2], $this->set->intersection(other: $other)->getItems());
        $this->assertSame([1], $this->set->difference(other: $other)->getItems());
    }

    // A permission granted on a copy must not reach the set it was copied from.
    #[Test]
    public function aCloneAndItsOriginalAreIndependent(): void
    {
        foreach ([1, 2, 3] as $element) {
            $this->set->add($element);
        }

        $clone = clone $this->set;
        $clone->add(4);
        $clone->remove(1);
        $this->set->add(5);
        $this->set->remove(2);

        $this->assertSame([2, 3, 4], $clone->getItems());
        $this->assertSame([1, 3, 5], $this->set->getItems());

        $clone->clear();
        $this->assertSame([1, 3, 5], $this->set->getItems());
        $this->assertSame(3, $this->set->size());
    }

    #[Test]
    public function anEmptySetClones(): void
    {
        $clone = clone $this->set;
        $clone->add(1);

        $this->assertSame([1], $clone->getItems());
        $this->assertSame([], $this->set->getItems());
    }
}
