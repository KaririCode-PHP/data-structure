<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Unit\Core\Map;

use KaririCode\DataStructure\Core\Map\TreeMap;
use KaririCode\DataStructure\Core\Tree\TreeMapNode;
use KaririCode\DataStructure\Exception\InvalidKeyTypeException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TreeMapTest extends TestCase
{
    private TreeMap $treeMap;

    protected function setUp(): void
    {
        parent::setUp();
        $this->treeMap = new TreeMap();
    }

    #[Test]
    public function insertIntoEmptyTree(): void
    {
        $this->treeMap->put(10, 'ten');

        $root = $this->getRootNode();
        $this->assertNotNull($root);
        $this->assertSame(10, $root->key);
        $this->assertSame('ten', $root->value);
        $this->assertTrue($root->isBlack());
    }

    #[Test]
    public function insertSecondNodeRightChild(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(20, 'twenty');

        $root = $this->getRootNode();
        $this->assertNotNull($root);
        $this->assertSame(10, $root->key);
        $this->assertSame('ten', $root->value);
        $this->assertTrue($root->isBlack());

        $rightChild = $root->right;
        $this->assertNotNull($rightChild);
        $this->assertSame(20, $rightChild->key);
        $this->assertSame('twenty', $rightChild->value);
        $this->assertTrue($rightChild->isRed());
    }

    #[Test]
    public function insertSecondNodeLeftChild(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');

        $root = $this->getRootNode();
        $this->assertNotNull($root);
        $this->assertSame(10, $root->key);
        $this->assertSame('ten', $root->value);
        $this->assertTrue($root->isBlack());

        $leftChild = $root->left;
        $this->assertNotNull($leftChild);
        $this->assertSame(5, $leftChild->key);
        $this->assertSame('five', $leftChild->value);
        $this->assertTrue($leftChild->isRed());
    }

    #[Test]
    public function insertDuplicateKey(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(10, 'new-ten');

        $root = $this->getRootNode();
        $this->assertNotNull($root);
        $this->assertSame(10, $root->key);
        $this->assertSame('new-ten', $root->value);
        $this->assertTrue($root->isBlack());
    }

    #[Test]
    public function putAndGet(): void
    {
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(3, 'three');
        $this->treeMap->put(7, 'seven');

        $this->assertEquals('five', $this->treeMap->get(5));
        $this->assertEquals('three', $this->treeMap->get(3));
        $this->assertEquals('seven', $this->treeMap->get(7));
        $this->assertNull($this->treeMap->get(10));
    }

    #[Test]
    public function removeDropsAKeyAndReportsAMissingOne(): void
    {
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(3, 'three');
        $this->treeMap->put(7, 'seven');

        $this->assertTrue($this->treeMap->remove(3));
        $this->assertNull($this->treeMap->get(3));
        $this->assertFalse($this->treeMap->remove(10));
    }

    #[Test]
    public function balancingAfterInsertion(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(20, 'twenty');
        $this->treeMap->put(30, 'thirty');

        $treeStructure = $this->getTreeStructure();
        $this->assertStringContainsString('20:twenty [BLACK]', $treeStructure);
        $this->assertStringContainsString('10:ten [RED]', $treeStructure);
        $this->assertStringContainsString('30:thirty [RED]', $treeStructure);
    }

    #[Test]
    public function balancingAfterRemoval(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');
        $this->treeMap->put(15, 'fifteen');
        $this->treeMap->put(30, 'thirty');

        $this->treeMap->remove(5);

        $treeStructure = $this->getTreeStructure();
        $this->assertStringContainsString('20:twenty [BLACK]', $treeStructure);
        $this->assertStringContainsString('10:ten [BLACK]', $treeStructure);
        $this->assertStringContainsString('30:thirty [BLACK]', $treeStructure);
        $this->assertStringContainsString('15:fifteen [RED]', $treeStructure);
    }

    // test size
    #[Test]
    public function checksSize(): void
    {
        $this->assertSame(0, $this->treeMap->size(), 'Initial size should be 0');

        $this->treeMap->put(1, 'one');
        $this->assertSame(1, $this->treeMap->size(), 'Size should be 1 after adding one element');

        $this->treeMap->put(2, 'two');
        $this->assertSame(2, $this->treeMap->size(), 'Size should be 2 after adding another element');

        $this->treeMap->put(1, 'one updated');
        $this->assertSame(2, $this->treeMap->size(), 'Size should remain 2 after updating an existing element');

        $this->treeMap->remove(1);
        $this->assertSame(1, $this->treeMap->size(), 'Size should be 1 after removing one element');

        $this->treeMap->remove(2);
        $this->assertSame(0, $this->treeMap->size(), 'Size should be 0 after removing all elements');
    }

    #[Test]
    public function getItems(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');

        $expectedItems = [
            5 => 'five',
            10 => 'ten',
            20 => 'twenty',
        ];

        $this->assertSame($expectedItems, $this->treeMap->getItems());
    }

    #[Test]
    public function complexOperations(): void
    {
        $operations = [
            [5, 'five'],
            [2, 'two'],
            [7, 'seven'],
            [1, 'one'],
            [3, 'three'],
            [6, 'six'],
            [8, 'eight'],
        ];

        foreach ($operations as [$key, $value]) {
            $this->treeMap->put($key, $value);
        }

        $this->treeMap->remove(2);
        $this->treeMap->remove(7);

        $expectedStructure = <<<TREE
            ├── 5:five [BLACK]
            │   ├── 3:three [BLACK]
            │   │   ├── 1:one [RED]
            │   └── 8:eight [BLACK]
            │       ├── 6:six [RED]

            TREE;

        $this->assertEquals($expectedStructure, $this->getTreeStructure());
    }

    #[Test]
    public function edgeCases(): void
    {
        // Test empty tree
        $this->assertNull($this->treeMap->get(1));
        $this->assertFalse($this->treeMap->remove(1));

        // Test single node
        $this->treeMap->put(1, 'one');
        $this->assertEquals('one', $this->treeMap->get(1));
        $this->assertTrue($this->treeMap->remove(1));
        $this->assertNull($this->treeMap->get(1));

        // Test duplicate keys
        $this->treeMap->put(1, 'one');
        $this->treeMap->put(1, 'uno');
        $this->assertEquals('uno', $this->treeMap->get(1));
    }

    #[Test]
    public function largeDataSet(): void
    {
        $data = range(1, 1000);
        shuffle($data);

        foreach ($data as $key) {
            $this->treeMap->put($key, "value_$key");
        }

        $this->assertEquals(1000, $this->countNodes());

        foreach ($data as $key) {
            $this->assertEquals("value_$key", $this->treeMap->get($key));
        }

        shuffle($data);
        $halfData = \array_slice($data, 0, 500);

        foreach ($halfData as $key) {
            $this->assertTrue($this->treeMap->remove($key));
        }

        $this->assertEquals(500, $this->countNodes());

        foreach ($data as $key) {
            if (\in_array($key, $halfData)) {
                $this->assertNull($this->treeMap->get($key));
            } else {
                $this->assertEquals("value_$key", $this->treeMap->get($key));
            }
        }
    }

    #[Test]
    public function transplantWhenUIsRoot(): void
    {
        $this->treeMap->put(10, 'ten');

        $reflection = new \ReflectionClass(TreeMap::class);
        $rootProperty = $reflection->getProperty('root');
        $rootProperty->setAccessible(true);

        $u = $rootProperty->getValue($this->treeMap);
        $v = new TreeMapNode(20, 'twenty');

        $transplantMethod = $reflection->getMethod('transplant');
        $transplantMethod->setAccessible(true);

        $transplantMethod->invoke($this->treeMap, $u, $v);

        $newRoot = $rootProperty->getValue($this->treeMap);
        $this->assertSame($v, $newRoot);
        $this->assertNull($v->parent);
    }

    // The red-black rules hold after every insertion and removal, against a
    // plain array as the reference for the contents.
    #[Test]
    public function redBlackRulesHoldAfterRandomInsertionsAndRemovals(): void
    {
        mt_srand(20261127);
        $reference = [];

        for ($step = 0; $step < 4000; ++$step) {
            $key = mt_rand(0, 150);
            if (mt_rand(0, 2) > 0) {
                $this->treeMap->put($key, 'v' . $step);
                $reference[$key] = 'v' . $step;
            } else {
                $this->assertSame(\array_key_exists($key, $reference), $this->treeMap->remove($key));
                unset($reference[$key]);
            }

            $this->assertRedBlackTree();
            $this->assertSame(\count($reference), $this->treeMap->size());
        }

        ksort($reference);
        $this->assertSame($reference, $this->treeMap->getItems());
    }

    // Removing a node with two children whose successor is black moves a
    // black node off the successor's path: its red child turns black.
    #[Test]
    public function removingANodeWhoseSuccessorIsBlackRebalances(): void
    {
        foreach ([1, 2, 3, 4] as $key) {
            $this->treeMap->put($key, (string) $key);
        }

        $this->assertTrue($this->treeMap->remove(2));

        $this->assertRedBlackTree();
        $this->assertSame([1, 3, 4], $this->treeMap->keys());
        $this->assertSame(3, $this->getRootNode()?->key);
    }

    // Removing a black node with one red child recolours the child, which
    // keeps the black height of that path.
    #[Test]
    public function removingABlackNodeWithOneChildRecoloursTheChild(): void
    {
        foreach ([20, 10, 30, 25] as $key) {
            $this->treeMap->put($key, (string) $key);
        }

        $this->assertTrue($this->treeMap->remove(30));

        $this->assertRedBlackTree();
        $this->assertSame([10, 20, 25], $this->treeMap->keys());
    }

    // Keys that neither order before nor after each other are one key, for
    // every operation, as put() already treated them.
    #[Test]
    public function keysThatCompareEqualAreTheSameKeyForEveryOperation(): void
    {
        $this->treeMap->put(1, 'int');
        $this->treeMap->put(1.0, 'float');

        $this->assertSame(1, $this->treeMap->size());
        $this->assertSame('float', $this->treeMap->get(1.0));
        $this->assertTrue($this->treeMap->containsKey('1'));
        $this->assertTrue($this->treeMap->remove(1.0));
        $this->assertSame(0, $this->treeMap->size());
    }

    #[Test]
    #[Group('fail-closed')]
    public function getItemsRejectsAKeyThatCannotBeAnArrayKey(): void
    {
        $this->treeMap->put(new \stdClass(), 'object');

        try {
            $this->treeMap->getItems();
            self::fail('Expected InvalidKeyTypeException 5401');
        } catch (InvalidKeyTypeException $e) {
            self::assertSame('stdClass', $e->type);
            self::assertSame(5401, $e->getCode());
        }
    }

    #[Test]
    public function getItemsConvertsScalarKeysAsArraysDo(): void
    {
        $this->treeMap->put(null, 'null');
        $this->treeMap->put(2.0, 'float');
        $this->treeMap->put('7', 'numeric string');

        $this->assertSame(['' => 'null', 2 => 'float', 7 => 'numeric string'], $this->treeMap->getItems());

        $booleans = new TreeMap();
        $booleans->put(true, 'bool');
        $this->assertSame([1 => 'bool'], $booleans->getItems());
    }

    #[Test]
    public function deleteRootNodeWithSingleChild(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');

        $reflection = new \ReflectionClass(TreeMap::class);
        $rootProperty = $reflection->getProperty('root');
        $rootProperty->setAccessible(true);

        $root = $rootProperty->getValue($this->treeMap);
        $node = $root->left;

        $deleteNodeMethod = $reflection->getMethod('deleteNode');
        $deleteNodeMethod->setAccessible(true);

        $deleteNodeMethod->invoke($this->treeMap, $root);

        $newRoot = $rootProperty->getValue($this->treeMap);
        $this->assertSame($node, $newRoot);
        $this->assertTrue($newRoot->isBlack());
        $this->assertNull($newRoot->parent);
    }

    // Teste para verificar a existência de uma chave.
    #[Test]
    public function containsKey(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(20, 'twenty');
        $this->assertTrue($this->treeMap->containsKey(10));
        $this->assertTrue($this->treeMap->containsKey(20));
        $this->assertFalse($this->treeMap->containsKey(30));
    }

    // Teste para obter todas as chaves do mapa.
    #[Test]
    public function keysComeInAscendingOrder(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');

        $expectedKeys = [5, 10, 20];
        $this->assertSame($expectedKeys, $this->treeMap->keys());
    }

    // Teste para obter todos os valores do mapa.
    #[Test]
    public function valuesComeInTheOrderOfTheirKeys(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');

        $expectedValues = ['five', 'ten', 'twenty'];
        $this->assertSame($expectedValues, $this->treeMap->values());
    }

    // Teste para limpar o mapa.
    #[Test]
    public function clearEmptiesTheMap(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');

        $this->treeMap->clear();
        $this->assertSame(0, $this->treeMap->size());
        $this->assertNull($this->treeMap->get(10));
        $this->assertNull($this->treeMap->get(5));
        $this->assertNull($this->treeMap->get(20));
    }

    // Teste para obter o iterador.
    #[Test]
    public function getIterator(): void
    {
        $this->treeMap->put(10, 'ten');
        $this->treeMap->put(5, 'five');
        $this->treeMap->put(20, 'twenty');

        $items = [];
        foreach ($this->treeMap as $key => $value) {
            $items[$key] = $value;
        }

        $expectedItems = [
            5 => 'five',
            10 => 'ten',
            20 => 'twenty',
        ];

        $this->assertSame($expectedItems, $items);
    }

    // Each row writes to one map after a clone; the other one must not notice.
    /**
     * @return iterable<string, array{\Closure(TreeMap): void}>
     */
    public static function writesToOneOfTwoMaps(): iterable
    {
        yield 'put a new key' => [static function (TreeMap $map): void {
            $map->put(99, 'new');
        }];
        yield 'replace a value' => [static function (TreeMap $map): void {
            $map->put(5, 'replaced');
        }];
        yield 'remove' => [static function (TreeMap $map): void {
            $map->remove(1);
            $map->remove(8);
        }];
        yield 'clear' => [static function (TreeMap $map): void {
            $map->clear();
        }];
    }

    /**
     * @param \Closure(TreeMap): void $write
     */
    #[Test]
    #[DataProvider('writesToOneOfTwoMaps')]
    public function aWriteToAClonePreservesTheOriginal(\Closure $write): void
    {
        $entries = $this->fillWithTwentyKeys();

        $clone = clone $this->treeMap;
        $write($clone);

        $this->assertNotSame($entries, $clone->getItems());
        $this->assertSame($entries, $this->treeMap->getItems());
        $this->assertRedBlackTree();
    }

    /**
     * @param \Closure(TreeMap): void $write
     */
    #[Test]
    #[DataProvider('writesToOneOfTwoMaps')]
    public function aWriteToTheOriginalPreservesTheClone(\Closure $write): void
    {
        $entries = $this->fillWithTwentyKeys();

        $clone = clone $this->treeMap;
        $write($this->treeMap);

        $this->assertNotSame($entries, $this->treeMap->getItems());
        $this->assertSame($entries, $clone->getItems());
        $this->assertSame(20, $clone->size());
    }

    // A wrong colour or parent link in the copy shows only when the tree is
    // rebalanced, so the rules are checked again after every further write.
    #[Test]
    public function redBlackRulesHoldInACloneAfterFurtherWrites(): void
    {
        $reference = $this->fillWithTwentyKeys();
        $this->treeMap = clone $this->treeMap;
        $this->assertRedBlackTree();

        mt_srand(20261228);
        for ($step = 0; $step < 500; ++$step) {
            $key = mt_rand(0, 40);
            if (mt_rand(0, 1) > 0) {
                $this->treeMap->put($key, 'v' . $step);
                $reference[$key] = 'v' . $step;
            } else {
                $this->assertSame(\array_key_exists($key, $reference), $this->treeMap->remove($key));
                unset($reference[$key]);
            }
            $this->assertRedBlackTree();
        }

        ksort($reference);
        $this->assertSame($reference, $this->treeMap->getItems());
    }

    #[Test]
    public function anEmptyMapClones(): void
    {
        $clone = clone $this->treeMap;
        $clone->put(1, 'one');

        $this->assertSame([1 => 'one'], $clone->getItems());
        $this->assertSame(0, $this->treeMap->size());
        $this->assertSame([], $this->treeMap->getItems());
    }

    // Keys and values are copied as PHP copies them: an object stays the same object.
    #[Test]
    public function aCloneHoldsTheSameValueObjects(): void
    {
        $value = new \stdClass();
        $this->treeMap->put(1, $value);

        $this->assertSame($value, (clone $this->treeMap)->get(1));
    }

    /**
     * @return array<int, string>
     */
    private function fillWithTwentyKeys(): array
    {
        $entries = [];
        foreach (range(1, 20) as $key) {
            $this->treeMap->put($key, "value_$key");
            $entries[$key] = "value_$key";
        }

        return $entries;
    }

    // Checks the red-black rules, the parent links and the key order.
    private function assertRedBlackTree(): void
    {
        $root = $this->getRootNode();
        if (null === $root) {
            $this->assertSame(0, $this->treeMap->size());

            return;
        }

        $this->assertTrue($root->isBlack(), 'The root is black.');
        $this->assertNull($root->parent, 'The root has no parent.');
        $this->assertSame($this->treeMap->size(), $this->countNodes());
        $this->blackHeight($root, null, null);
    }

    private function blackHeight(?TreeMapNode $node, mixed $lower, mixed $upper): int
    {
        if (null === $node) {
            return 1;
        }

        if (null !== $lower) {
            $this->assertGreaterThan($lower, $node->key, 'Keys are in order.');
        }
        if (null !== $upper) {
            $this->assertLessThan($upper, $node->key, 'Keys are in order.');
        }

        foreach ([$node->left, $node->right] as $child) {
            if (null !== $child) {
                $this->assertSame($node, $child->parent, 'A child points to its parent.');
                if ($node->isRed()) {
                    $this->assertTrue($child->isBlack(), 'A red node has black children.');
                }
            }
        }

        $left = $this->blackHeight($node->left, $lower, $node->key);
        $right = $this->blackHeight($node->right, $node->key, $upper);
        $this->assertSame($left, $right, 'Every path has the same number of black nodes.');

        return $left + ($node->isBlack() ? 1 : 0);
    }

    // Helper method to get the root node of the tree.
    private function getRootNode(): ?TreeMapNode
    {
        $reflection = new \ReflectionClass($this->treeMap);
        $rootProperty = $reflection->getProperty('root');
        $rootProperty->setAccessible(true);

        return $rootProperty->getValue($this->treeMap);
    }

    // Helper method to count the nodes in the tree.
    private function countNodes(): int
    {
        $reflection = new \ReflectionClass($this->treeMap);
        $rootProperty = $reflection->getProperty('root');
        $rootProperty->setAccessible(true);
        $root = $rootProperty->getValue($this->treeMap);

        return $this->countNodesRecursive($root);
    }

    // Recursive method to count nodes in the tree.
    private function countNodesRecursive(?TreeMapNode $node): int
    {
        if (null === $node) {
            return 0;
        }

        return 1 + $this->countNodesRecursive($node->left) + $this->countNodesRecursive($node->right);
    }

    // Helper method to get the tree structure as a string.
    private function getTreeStructure(): string
    {
        $reflection = new \ReflectionClass($this->treeMap);
        $rootProperty = $reflection->getProperty('root');
        $rootProperty->setAccessible(true);
        $root = $rootProperty->getValue($this->treeMap);

        return $this->printTree($root);
    }

    // Recursive method to print the tree structure.
    private function printTree(?TreeMapNode $node, string $prefix = '', bool $isLeft = true): string
    {
        if (null === $node) {
            return '';
        }

        $result = $prefix;

        if ('' === $prefix) {
            $result .= '├── ';
        } else {
            $result .= $isLeft ? '├── ' : '└── ';
        }

        $result .= $node->key . ':' . $node->value . ' [' . ($node->isRed() ? 'RED' : 'BLACK') . "]\n";

        $newPrefix = $prefix . ($isLeft ? '│   ' : '    ');
        $result .= $this->printTree($node->left, $newPrefix, true);
        $result .= $this->printTree($node->right, $newPrefix, false);

        return $result;
    }
}
