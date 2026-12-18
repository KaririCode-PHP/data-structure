<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Core\Map;

use KaririCode\Contract\DataStructure\Behavioral\IterableCollection;
use KaririCode\Contract\DataStructure\Map;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;

/**
 * HashMap implementation.
 *
 * This class implements a hash map using PHP's built-in array as the underlying storage.
 * It provides O(1) average time complexity for put, get, and remove operations.
 * It now properly handles object keys by using their hash.
 *
 * @category  Maps
 *
 * @author    Walmir Silva <walmir.silva@kariricode.org>
 * @license   MIT
 *
 * @implements \IteratorAggregate<int|string, mixed>
 *
 * @see       https://kariricode.org/
 * @api
 */
class HashMap implements Map, IterableCollection, \IteratorAggregate
{
    /** @var array<int|string, mixed> */
    private array $map = [];

    /**
     * Converts a mixed-type key into a valid array key (int or string).
     *
     * @param mixed $key the original key
     *
     * @throws InvalidKeyTypeException if the key is neither a scalar nor an object, such as an array
     *
     * @return int|string the converted key
     */
    private function getInternalKey(mixed $key): int|string
    {
        if (\is_object($key)) {
            return spl_object_hash($key);
        }

        if (! \is_scalar($key) && null !== $key) {
            throw InvalidKeyTypeException::notScalarOrObject(get_debug_type($key));
        }

        // For scalar types (int, string, bool, float) and null, PHP's implicit
        // conversion for array keys is the desired behavior.
        // This explicit conversion helps static analysis tools understand the types.
        if (\is_bool($key)) {
            return (int) $key;
        }
        if (\is_float($key)) {
            return (int) $key;
        }
        if (null === $key) {
            return '';
        }

        return $key; // The key is now guaranteed to be an int or string.
    }

    #[\Override]
    public function put(mixed $key, mixed $value): void
    {
        $internalKey = $this->getInternalKey($key);
        $this->map[$internalKey] = $value;
    }

    #[\Override]
    public function get(mixed $key): mixed
    {
        $internalKey = $this->getInternalKey($key);

        return $this->map[$internalKey] ?? null;
    }

    #[\Override]
    public function remove(mixed $key): bool
    {
        // The key conversion is done here, ensuring the type is safe.
        $internalKey = $this->getInternalKey($key);

        // The check is performed with the already handled key (int|string).
        if (\array_key_exists($internalKey, $this->map)) {
            unset($this->map[$internalKey]);

            return true;
        }

        return false;
    }

    #[\Override]
    public function containsKey(mixed $key): bool
    {
        // The key conversion is also done here.
        $internalKey = $this->getInternalKey($key);

        return \array_key_exists($internalKey, $this->map);
    }

    #[\Override]
    public function size(): int
    {
        return \count($this->map);
    }

    #[\Override]
    public function clear(): void
    {
        $this->map = [];
    }

    /**
     * @return list<int|string>
     */
    #[\Override]
    public function keys(): array
    {
        return array_keys($this->map);
    }

    /**
     * @return list<mixed>
     */
    #[\Override]
    public function values(): array
    {
        return array_values($this->map);
    }

    /**
     * @return \Iterator<int|string, mixed>
     */
    #[\Override]
    public function getIterator(): \Iterator
    {
        return new \ArrayIterator($this->map);
    }
}
