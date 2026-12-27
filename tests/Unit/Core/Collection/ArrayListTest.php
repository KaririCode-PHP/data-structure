<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Collection;

use KaririCode\DataStructure\Core\Collection\ArrayList;
use KaririCode\DataStructure\Exception\DsCode;
use KaririCode\DataStructure\Exception\IndexOutOfRangeException;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArrayListTest extends TestCase
{
    #[Test]
    public function addElementAddsElementToList(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $this->assertSame([1], $list->getItems());
    }

    #[Test]
    public function addAllElementsAddsAllElementsFromAnotherCollection(): void
    {
        $list1 = new ArrayList();
        $list1->add(1);
        $list1->add(2);

        $list2 = new ArrayList();
        $list2->addAll($list1);

        $this->assertSame([1, 2], $list2->getItems());
    }

    #[Test]
    public function removeElementRemovesElementFromList(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $this->assertTrue($list->remove(1));
        $this->assertFalse($list->remove(3));
        $this->assertSame([2], $list->getItems());
    }

    #[Test]
    public function containsElementReturnsTrueIfElementExists(): void
    {
        $list = new ArrayList();
        $list->add(1);

        $this->assertTrue($list->contains(1));
        $this->assertFalse($list->contains(2));
    }

    #[Test]
    public function clearElementsRemovesAllElementsFromList(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->clear();

        $this->assertTrue($list->size() <= 0);
        $this->assertSame([], $list->getItems());
    }

    #[Test]
    public function isEmptyReturnsTrueIfListIsEmpty(): void
    {
        $list = new ArrayList();
        $this->assertTrue($list->size() <= 0);

        $list->add(1);
        $this->assertFalse($list->size() <= 0);
    }

    #[Test]
    public function getItemsReturnsAllElementsInList(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $this->assertSame([1, 2], $list->getItems());
    }

    #[Test]
    public function countElementsReturnsNumberOfElementsInList(): void
    {
        $list = new ArrayList();
        $this->assertSame(0, $list->size());

        $list->add(1);
        $list->add(2);
        $this->assertSame(2, $list->size());
    }

    #[Test]
    #[Group('fail-closed')]
    public function getElementByIndexThrowsExceptionForInvalidIndex(): void
    {
        $this->expectException(\OutOfRangeException::class);

        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $this->assertSame(1, $list->get(0));
        $this->assertSame(2, $list->get(1));
        $list->get(2); // This should throw an exception
    }

    #[Test]
    #[Group('fail-closed')]
    public function setElementByIndexThrowsExceptionForInvalidIndex(): void
    {
        $this->expectException(\OutOfRangeException::class);

        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $list->set(1, 3);
        $this->assertSame(3, $list->get(1));
        $list->set(2, 4); // This should throw an exception
    }

    #[Test]
    public function iterationOverElementsReturnsAllElements(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);
        $list->add(3);

        $items = [];
        foreach ($list->getItems() as $item) {
            $items[] = $item;
        }

        $this->assertSame([1, 2, 3], $items);
    }

    #[Test]
    public function differentDataTypesCanBeAddedToList(): void
    {
        $list = new ArrayList();
        $list->add('string');
        $list->add(123);
        $list->add(45.6);
        $list->add(['key' => 'value']);
        $list->add(new \stdClass());

        $this->assertSame('string', $list->get(0));
        $this->assertSame(123, $list->get(1));
        $this->assertSame(45.6, $list->get(2));
        $this->assertSame(['key' => 'value'], $list->get(3));
        $this->assertInstanceOf(\stdClass::class, $list->get(4));
    }

    #[Test]
    public function massAddAndRemoveHandlesLargeNumberOfElements(): void
    {
        $list = new ArrayList();

        for ($i = 0; $i < 1000; ++$i) {
            $list->add($i);
        }

        $this->assertSame(1000, $list->size());

        for ($i = 0; $i < 1000; ++$i) {
            $list->remove($i);
        }

        $this->assertTrue($list->size() <= 0);
    }

    #[Test]
    public function indexConsistencyAfterRemoval(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);
        $list->add(3);

        $list->remove(2);

        $this->assertSame(1, $list->get(0));
        $this->assertSame(3, $list->get(1));

        $this->expectException(\OutOfRangeException::class);
        $list->get(2);
    }

    #[Test]
    #[Group('fail-closed')]
    public function outOfBoundsAccessThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);

        $list = new ArrayList();
        $list->add(1);
        $list->get(1); // This should throw an exception
    }

    #[Test]
    #[Group('fail-closed')]
    public function outOfBoundsSetThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);

        $list = new ArrayList();
        $list->add(1);
        $list->set(1, 2); // This should throw an exception
    }

    #[Test]
    #[Group('fail-closed')]
    public function outOfBoundsRemoveReturnsFalse(): void
    {
        $list = new ArrayList();
        $list->add(1);

        $this->assertFalse($list->remove(2)); // Attempt to remove a non-existent element
    }

    #[Test]
    public function handlingNullValuesCorrectly(): void
    {
        $list = new ArrayList();
        $list->add(null);

        $this->assertTrue($list->contains(null));
        $this->assertTrue($list->remove(null));
        $this->assertFalse($list->contains(null));
    }

    #[Test]
    public function serializationAndDeserialization(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $serialized = serialize($list);
        $unserializedList = unserialize($serialized);

        $this->assertEquals($list->getItems(), $unserializedList->getItems());
    }

    #[Test]
    public function cloningCreatesIndependentCopy(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);

        $clonedList = clone $list;

        $this->assertEquals($list->getItems(), $clonedList->getItems());

        // Modify the cloned list and ensure the original list remains unchanged
        $clonedList->add(3);
        $this->assertNotEquals($list->getItems(), $clonedList->getItems());
        $this->assertEquals([1, 2], $list->getItems());
        $this->assertEquals([1, 2, 3], $clonedList->getItems());
    }

    #[Test]
    public function listIntegrityAfterMixedOperations(): void
    {
        $list = new ArrayList();
        $list->add(1);
        $list->add(2);
        $list->remove(1);
        $list->add(3);
        $list->clear();
        $list->add(4);
        $list->set(0, 5);

        $this->assertSame([5], $list->getItems());
    }

    // get() and set() take the parameter names of the contract's Indexable,
    // so named arguments written against the interface work.
    #[Test]
    public function getAndSetAcceptTheContractParameterNames(): void
    {
        $list = new ArrayList();
        $list->add('a');

        $list->set(index: 0, element: 'b');

        $this->assertSame('b', $list->get(index: 0));
    }

    #[Test]
    public function aMissingIndexCarriesItOutsideTheMessage(): void
    {
        $list = new ArrayList();
        $list->add('a');

        try {
            $list->get(7);
            self::fail('Expected IndexOutOfRangeException 5402');
        } catch (IndexOutOfRangeException $e) {
            self::assertSame(7, $e->index);
            self::assertSame(DsCode::IndexOutOfRange, $e->errorCode);
            self::assertStringNotContainsString('7', $e->getMessage());
        }
    }

    #[Test]
    public function anIndexThatIsNeitherAnIntegerNorAStringIsMisuse(): void
    {
        $list = new ArrayList();
        $list->add('a');

        try {
            $list->get(new \stdClass());
            self::fail('Expected InvalidKeyTypeException 5401');
        } catch (InvalidKeyTypeException $e) {
            self::assertSame('stdClass', $e->type);
        }
    }
}
