<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Exception;

use KaririCode\Contract\Exception\Configuration;
use KaririCode\DataStructure\Exception\BrokenInvariantException;
use KaririCode\DataStructure\Exception\DataStructureException;
use KaririCode\DataStructure\Exception\DsCode;
use KaririCode\DataStructure\Exception\ElementNotFoundException;
use KaririCode\DataStructure\Exception\IndexOutOfRangeException;
use KaririCode\DataStructure\Exception\InvalidCapacityException;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;
use KaririCode\DataStructure\Exception\RootReplacementException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/**
 * Each named constructor of each final exception: its code, its family,
 * its message and its typed data (KaririCode Specification 4.8.1 §8.4,
 * ADR-001). A message states the rule and repeats no value it was given
 * (E-047).
 */
#[CoversClass(InvalidCapacityException::class)]
#[CoversClass(InvalidKeyTypeException::class)]
#[CoversClass(IndexOutOfRangeException::class)]
#[CoversClass(ElementNotFoundException::class)]
#[CoversClass(RootReplacementException::class)]
#[CoversClass(BrokenInvariantException::class)]
#[CoversClass(DsCode::class)]
final class NamedConstructorsTest extends TestCase
{
    /** @return iterable<string, array{\Closure(): DataStructureException, DsCode, class-string, string, array<string, mixed>}> */
    public static function constructors(): iterable
    {
        yield 'InvalidCapacityException::belowOne' => [static fn (): DataStructureException => InvalidCapacityException::belowOne(capacity: 0), DsCode::InvalidCapacity, Configuration::class, '[DS_5400] The initial capacity must be at least 1.', ['capacity' => 0]];
        yield 'InvalidKeyTypeException::notIntOrString' => [static fn (): DataStructureException => InvalidKeyTypeException::notIntOrString(type: 'array'), DsCode::InvalidKeyType, Configuration::class, '[DS_5401] An index or a key of this structure must be an integer or a string.', ['type' => 'array']];
        yield 'InvalidKeyTypeException::notScalarOrObject' => [static fn (): DataStructureException => InvalidKeyTypeException::notScalarOrObject(type: 'array'), DsCode::InvalidKeyType, Configuration::class, '[DS_5401] A key of a HashMap must be a scalar or an object.', ['type' => 'array']];
        yield 'IndexOutOfRangeException::noElementAt' => [static fn (): DataStructureException => IndexOutOfRangeException::noElementAt(index: 7), DsCode::IndexOutOfRange, Configuration::class, '[DS_5402] The structure holds no element at the index.', ['index' => 7]];
        yield 'ElementNotFoundException::noEqualElement' => [static fn (): DataStructureException => ElementNotFoundException::noEqualElement(), DsCode::ElementNotFound, Configuration::class, '[DS_5403] The list holds no element equal to the value.', []];
        yield 'RootReplacementException::withoutParent' => [static fn (): DataStructureException => RootReplacementException::withoutParent(), DsCode::RootReplacement, Configuration::class, '[DS_5404] A node without a parent cannot be replaced; replace the root of its tree instead.', []];
        yield 'BrokenInvariantException::rotationWithoutRightChild' => [static fn (): DataStructureException => BrokenInvariantException::rotationWithoutRightChild(), DsCode::BrokenInvariant, Configuration::class, '[DS_5470] A left rotation needs a right child.', []];
        yield 'BrokenInvariantException::rotationWithoutLeftChild' => [static fn (): DataStructureException => BrokenInvariantException::rotationWithoutLeftChild(), DsCode::BrokenInvariant, Configuration::class, '[DS_5470] A right rotation needs a left child.', []];
        yield 'BrokenInvariantException::redNodeWithoutParent' => [static fn (): DataStructureException => BrokenInvariantException::redNodeWithoutParent(), DsCode::BrokenInvariant, Configuration::class, '[DS_5470] A red node has no parent.', []];
        yield 'BrokenInvariantException::doublyBlackNodeWithoutSibling' => [static fn (): DataStructureException => BrokenInvariantException::doublyBlackNodeWithoutSibling(), DsCode::BrokenInvariant, Configuration::class, '[DS_5470] A doubly black node has no sibling.', []];
    }

    /**
     * @param \Closure(): DataStructureException $build
     * @param class-string $family
     * @param array<string, mixed> $data
     */
    #[Test]
    #[DataProvider('constructors')]
    public function eachNamedConstructorCarriesItsCodeFamilyMessageAndData(\Closure $build, DsCode $code, string $family, string $message, array $data): void
    {
        $exception = $build();

        self::assertInstanceOf($family, $exception);
        self::assertSame($code, $exception->errorCode);
        self::assertSame($code->value, $exception->getCode());
        self::assertSame($message, $exception->getMessage());

        foreach ($data as $property => $value) {
            self::assertSame($value, new ReflectionProperty($exception, $property)->getValue($exception), $property);
        }
    }
}
