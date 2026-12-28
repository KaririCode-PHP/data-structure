<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Map;

use KaririCode\DataStructure\Core\Map\HashMap;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HashMapTest extends TestCase
{
    private HashMap $hashMap;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hashMap = new HashMap();
    }

    #[Test]
    public function putAddsKeyValuePairToMap(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $this->assertSame('value1', $map->get('key1'));
    }

    #[Test]
    public function getReturnsValueForKey(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $this->assertSame('value1', $map->get('key1'));
        $this->assertNull($map->get('key2'));
    }

    #[Test]
    public function removeDeletesKeyValuePairFromMap(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $this->assertTrue($map->remove('key1'));
        $this->assertFalse($map->remove('key2'));
        $this->assertNull($map->get('key1'));
    }

    #[Test]
    public function containsKeyReturnsTrueIfKeyExists(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $this->assertTrue($map->containsKey('key1'));
        $this->assertFalse($map->containsKey('key2'));
    }

    #[Test]
    public function clearRemovesAllKeyValuePairsFromMap(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $map->put('key2', 'value2');
        $map->clear();
        $this->assertSame(0, $map->size());
        $this->assertNull($map->get('key1'));
        $this->assertNull($map->get('key2'));
    }

    #[Test]
    public function keysReturnsAllKeysInMap(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $map->put('key2', 'value2');
        $this->assertSame(['key1', 'key2'], $map->keys());
    }

    #[Test]
    public function valuesReturnsAllValuesInMap(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $map->put('key2', 'value2');
        $this->assertSame(['value1', 'value2'], $map->values());
    }

    #[Test]
    public function sizeReturnsNumberOfKeyValuePairsInMap(): void
    {
        $map = new HashMap();
        $this->assertSame(0, $map->size());
        $map->put('key1', 'value1');
        $map->put('key2', 'value2');
        $this->assertSame(2, $map->size());
    }

    #[Test]
    public function handlingNullValuesCorrectly(): void
    {
        $map = new HashMap();
        $map->put('key1', null);
        $this->assertTrue($map->containsKey('key1'));
        $this->assertNull($map->get('key1'));
        $this->assertTrue($map->remove('key1'));
        $this->assertFalse($map->containsKey('key1'));
    }

    #[Test]
    public function putReplacesValueForExistingKey(): void
    {
        $map = new HashMap();
        $map->put('key1', 'value1');
        $map->put('key1', 'value2');
        $this->assertSame('value2', $map->get('key1'));
    }

    #[Test]
    public function getIterator(): void
    {
        $this->hashMap->put(1, 'one');
        $this->hashMap->put(2, 'two');
        $this->hashMap->put(3, 'three');

        $items = [];
        foreach ($this->hashMap as $key => $value) {
            $items[$key] = $value;
        }

        $expectedItems = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
        ];

        $this->assertSame($expectedItems, $items);
    }

    #[Test]
    public function anArrayKeyIsMisuseNamedByItsType(): void
    {
        try {
            new HashMap()->put([1, 2], 'x');
            self::fail('Expected InvalidKeyTypeException 5401');
        } catch (InvalidKeyTypeException $e) {
            self::assertSame('array', $e->type);
            self::assertSame('[DS_5401] A key of a HashMap must be a scalar or an object.', $e->getMessage());
        }
    }

    // PHP gives the hash of a freed object to the next one it creates, so the
    // map has to keep its key objects alive.
    #[Test]
    public function aNewObjectDoesNotFindTheEntryOfADroppedKey(): void
    {
        $key = new \stdClass();
        $this->hashMap->put($key, 'first');
        unset($key);

        $other = new \stdClass();

        $this->assertFalse($this->hashMap->containsKey($other));
        $this->assertNull($this->hashMap->get($other));
        $this->assertFalse($this->hashMap->remove($other));

        $this->hashMap->put($other, 'second');
        $this->assertSame(['first', 'second'], $this->hashMap->values());
    }

    #[Test]
    public function anObjectKeyIsReportedByItsHash(): void
    {
        $key = new \stdClass();
        $this->hashMap->put($key, 'value');

        $this->assertSame('value', $this->hashMap->get($key));
        $this->assertSame([spl_object_hash($key)], $this->hashMap->keys());
    }

    #[Test]
    public function removeReleasesTheKeyObject(): void
    {
        $key = new \stdClass();
        $reference = \WeakReference::create($key);
        $this->hashMap->put($key, 'value');

        $this->assertTrue($this->hashMap->remove($key));
        unset($key);

        $this->assertNull($reference->get());
    }

    #[Test]
    public function clearReleasesTheKeyObjects(): void
    {
        $key = new \stdClass();
        $reference = \WeakReference::create($key);
        $this->hashMap->put($key, 'value');
        unset($key);
        $this->assertNotNull($reference->get());

        $this->hashMap->clear();

        $this->assertNull($reference->get());
    }
}
