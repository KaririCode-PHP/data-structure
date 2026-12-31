<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Conformance;

use FilesystemIterator;
use KaririCode\Contract\DataStructure\Structural\Collection;
use KaririCode\Contract\Exception\Configuration;
use KaririCode\DataStructure\Exception\DataStructureException;
use KaririCode\DataStructure\Exception\DsCode;
use KaririCode\DataStructure\Exception\InvalidCapacityException;
use KaririCode\Exception\ErrorCode;
use PhpToken;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionFunction;
use ReflectionIntersectionType;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionType;
use ReflectionUnionType;
use SplFileInfo;
use Throwable;

/**
 * The rules of the KaririCode Specification (§8.4, §17.1, §18, §29.2, §31,
 * §32) that apply to this package, read from the types of src/ and from
 * composer.json. ExceptionShapeTest holds the shape of a failure class and the
 * contradicting names, and TestNamesTest the names of the tests.
 *
 * A rule that the code cannot meet before the next major release has its
 * exceptions in a constant below, with the reason. The lists are exact: a new
 * deviation fails, and so does a listed one that no longer exists.
 */
#[CoversNothing]
final class SpecConformanceTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../..';

    private const string PACKAGE = 'KaririCode\\DataStructure\\';

    /** Concrete classes open to inheritance: `final` would break an application that extends one, so it waits for the next major release. */
    private const array OPEN_UNTIL_NEXT_MAJOR = [
        'Core\\Collection\\ArrayList',
        'Core\\Collection\\LinkedList',
        'Core\\Collection\\Node',
        'Core\\Heap\\BinaryHeap',
        'Core\\Map\\HashMap',
        'Core\\Map\\TreeMap',
        'Core\\Queue\\ArrayDeque',
        'Core\\Queue\\ArrayQueue',
        'Core\\Set\\TreeSet',
        'Core\\Stack\\ArrayStack',
        'Core\\Tree\\TreeMapNode',
        'Core\\Tree\\TreeNode',
    ];

    /** The links of a node, which the structure that owns the node rewrites; private links change the `@api` nodes, so they wait for the next major release. */
    private const array PUBLIC_WRITES_UNTIL_NEXT_MAJOR = [
        'Core\\Collection\\Node::$data',
        'Core\\Collection\\Node::$next',
        'Core\\Collection\\Node::$prev',
        'Core\\Tree\\TreeMapNode::$color',
        'Core\\Tree\\TreeMapNode::$key',
        'Core\\Tree\\TreeMapNode::$left',
        'Core\\Tree\\TreeMapNode::$parent',
        'Core\\Tree\\TreeMapNode::$right',
        'Core\\Tree\\TreeMapNode::$value',
        'Core\\Tree\\TreeNode::$key',
        'Core\\Tree\\TreeNode::$left',
        'Core\\Tree\\TreeNode::$parent',
        'Core\\Tree\\TreeNode::$right',
        'Core\\Tree\\TreeNode::$value',
    ];

    /** The accessors, all deprecated in 2.2.0 for items(). The next major release removes them (§32.3). */
    private const array GETTERS_UNTIL_NEXT_MAJOR = [
        'Core\\Collection\\ArrayList::getItems',
        'Core\\Collection\\LinkedList::getItems',
        'Core\\Map\\TreeMap::getItems',
        'Core\\Queue\\CircularArrayQueue::getItems',
        'Core\\Set\\TreeSet::getItems',
        'Core\\Stack\\ArrayStack::getItems',
    ];

    /** The query of Collection that only one major version of Contract declares: getItems() in 2.x, items() in 3.0. PHP refuses `#[\Override]` on it with the other version. */
    private const array UNMARKED_WHILE_TWO_CONTRACTS_FIT = [
        'Core\\Collection\\ArrayList::',
        'Core\\Collection\\LinkedList::',
    ];

    /** Mutators of the nodes, which keep the two directions of a link equal; same reason. */
    private const array SETTERS_UNTIL_NEXT_MAJOR = [
        'Core\\Tree\\TreeMapNode::setBlack',
        'Core\\Tree\\TreeMapNode::setLeft',
        'Core\\Tree\\TreeMapNode::setRed',
        'Core\\Tree\\TreeMapNode::setRight',
        'Core\\Tree\\TreeNode::setLeft',
        'Core\\Tree\\TreeNode::setRight',
    ];

    /** __construct() and __clone() are not in this list: a structure of objects copies them when it is cloned. */
    private const array FORBIDDEN_METHODS = ['toarray', 'fromarray', 'jsonserialize', '__get', '__set', '__isset', '__unset', '__call', '__callstatic', '__tostring', '__invoke'];

    /** The labels of a reference docblock (§17.1). */
    private const array DOCBLOCK_LABELS = ['Preconditions:', 'Thread-safety:', 'Side effects:', 'Example:', 'References:'];

    /** Extensions that no PHP build leaves out. */
    private const array BUNDLED = ['Core', 'date', 'hash', 'json', 'pcre', 'random', 'Reflection', 'SPL', 'standard'];

    // ── Types (§18, §29.2, §31) ──────────────────────────────────────

    #[Test]
    public function eachFileIsStrictAndDeclaresTheTypeItsPathNames(): void
    {
        foreach (self::sources() as $type => $code) {
            self::assertStringContainsString('declare(strict_types=1);', $code, $type);
            self::assertTrue(class_exists($type) || interface_exists($type) || trait_exists($type), $type . ' is not where PSR-4 looks for it');
            self::assertSame(1, preg_match_all('/^(?:(?:abstract|final|readonly) )*(?:class|interface|trait|enum) \w+/m', $code), $type . ': one type per file');
        }
    }

    #[Test]
    public function sourceHoldsOnlyTheRolesOfTheStructure(): void
    {
        $roles = ['Attribute', 'Configuration', 'Contract', 'Core', 'Enum', 'Event', 'Exception', 'Integration', 'Provider', 'ValueObject'];

        self::assertSame([], self::violations(static fn (ReflectionClass $type): array => \in_array(explode('\\', self::short($type))[0], $roles, true) ? [] : [self::short($type)]));
    }

    #[Test]
    public function concreteClassesAreFinal(): void
    {
        $open = self::violations(static fn (ReflectionClass $type): array => $type->isInterface() || $type->isTrait() || $type->isAbstract() || $type->isFinal() ? [] : [self::short($type)]);

        self::assertSame(self::OPEN_UNTIL_NEXT_MAJOR, $open);
    }

    #[Test]
    public function onlyTheNodesHaveAPropertyThatCallersCanWrite(): void
    {
        $writable = self::violations(static function (ReflectionClass $type): array {
            $found = [];

            foreach (self::ownProperties($type) as $property) {
                if ($property->isPublic() && ! $property->isReadOnly() && ! $property->isPrivateSet() && ! $property->isProtectedSet() && ! $property->isVirtual() && ! $type->isInterface()) {
                    $found[] = self::short($type) . '::$' . $property->getName();
                }
            }

            return $found;
        });

        self::assertSame(self::PUBLIC_WRITES_UNTIL_NEXT_MAJOR, $writable);
    }

    #[Test]
    public function noTypeSerializesItselfOrAnswersMagicCalls(): void
    {
        self::assertSame([], self::violations(static fn (ReflectionClass $type): array => self::methodsNamed(
            $type,
            static fn (ReflectionMethod $method): bool => \in_array(strtolower($method->getName()), self::FORBIDDEN_METHODS, true),
        )));
    }

    #[Test]
    public function accessorsAndMutatorsAreImposedOrListed(): void
    {
        $getters = self::violations(static fn (ReflectionClass $type): array => self::methodsNamed(
            $type,
            static fn (ReflectionMethod $method): bool => preg_match('/\Aget[A-Z]/', $method->getName()) === 1 && $method->getNumberOfParameters() === 0 && ($method->getName() === 'getItems' || ! self::isImposed($method)),
        ));
        $setters = self::violations(static fn (ReflectionClass $type): array => self::methodsNamed(
            $type,
            static fn (ReflectionMethod $method): bool => preg_match('/\Aset[A-Z]/', $method->getName()) === 1 && ! self::isImposed($method),
        ));

        self::assertSame(self::GETTERS_UNTIL_NEXT_MAJOR, $getters);
        self::assertSame(self::SETTERS_UNTIL_NEXT_MAJOR, $setters);
    }

    #[Test]
    public function eachDeprecatedAccessorNamesItsVersionAndItsReplacement(): void
    {
        foreach (self::GETTERS_UNTIL_NEXT_MAJOR as $getter) {
            [$type, $name] = explode('::', $getter);
            $method = new ReflectionMethod(self::PACKAGE . $type, $name);

            self::assertStringContainsString("\n     * @deprecated 2.2.0 Use items().\n", (string) $method->getDocComment(), $getter);
            self::assertSame([], $method->getAttributes(\Deprecated::class), $getter . ': a deprecation raises no notice at run time');
            self::assertTrue($method->getDeclaringClass()->getMethod('items')->isPublic(), $getter);
        }
    }

    #[Test]
    public function noMethodReturnsANullableCollection(): void
    {
        self::assertSame([], self::violations(static fn (ReflectionClass $type): array => self::methodsNamed(
            $type,
            static fn (ReflectionMethod $method): bool => $method->getReturnType()?->allowsNull() === true
                && array_filter(self::typeNames($method->getReturnType()), self::isCollection(...)) !== [],
        )), 'an empty collection says that there is nothing');
    }

    #[Test]
    public function namesCarryNoInterfaceSuffixNorVagueNoun(): void
    {
        self::assertSame([], self::violations(static fn (ReflectionClass $type): array => preg_match('/(?:Interface|Manager|Helper|Utils?|Utility)\z/', $type->getShortName()) === 1 ? [self::short($type)] : []));
    }

    #[Test]
    public function inheritanceInsideThePackageIsAtMostTwoLevelsDeep(): void
    {
        self::assertSame([], self::violations(static function (ReflectionClass $type): array {
            $depth = 1;

            for ($parent = $type->getParentClass(); $parent !== false; $parent = $parent->getParentClass()) {
                $depth += str_starts_with($parent->getName(), self::PACKAGE) ? 1 : 0;
            }

            return $depth > 2 ? [self::short($type)] : [];
        }));
    }

    #[Test]
    public function noTypeKeepsStaticState(): void
    {
        self::assertSame([], self::violations(static function (ReflectionClass $type): array {
            $found = [];

            foreach (self::ownProperties($type) as $property) {
                if ($property->isStatic()) {
                    $found[] = self::short($type) . '::$' . $property->getName();
                }
            }

            foreach (self::ownMethods($type) as $method) {
                if ($method->getStaticVariables() !== []) {
                    $found[] = self::short($type) . '::' . $method->getName();
                }
            }

            return $found;
        }));
    }

    #[Test]
    public function constantsAreTypedAndImplementedMethodsAreMarked(): void
    {
        $query = method_exists(Collection::class, 'items') ? 'items' : 'getItems';
        $unmarked = array_map(static fn (string $type): string => $type . $query, self::UNMARKED_WHILE_TWO_CONTRACTS_FIT);

        self::assertSame($unmarked, self::violations(static function (ReflectionClass $type): array {
            $found = self::methodsNamed($type, static fn (ReflectionMethod $method): bool => ! $type->isInterface() && self::isImposed($method) && $method->getAttributes(\Override::class) === []);

            foreach ($type->getReflectionConstants() as $constant) {
                if ($constant->getDeclaringClass()->getName() === $type->getName() && ! $constant->isEnumCase() && ! $constant->hasType()) {
                    $found[] = self::short($type) . '::' . $constant->getName();
                }
            }

            return $found;
        }));
    }

    #[Test]
    public function noCatchHidesAFailure(): void
    {
        foreach (self::sources() as $type => $code) {
            $catches = array_filter(PhpToken::tokenize($code), static fn (PhpToken $token): bool => $token->is(T_CATCH));

            self::assertSame([], $catches, $type . ': a structure lets a failure reach its caller');
        }
    }

    // ── Reference and compatibility (§17.1, §32.3) ───────────────────

    #[Test]
    public function eachTypeHasOneTierAndACompleteReference(): void
    {
        self::assertSame([], self::violations(static function (ReflectionClass $type): array {
            $doc = (string) $type->getDocComment();
            $found = \count(self::tiers($type)) === 1 ? [] : [self::short($type) . ': ' . \count(self::tiers($type)) . ' tiers'];

            foreach (self::DOCBLOCK_LABELS as $label) {
                if (! str_contains($doc, "\n * " . $label)) {
                    $found[] = self::short($type) . ': no ' . $label;
                }
            }

            return $found;
        }));
    }

    #[Test]
    public function aStableSignatureNamesOnlyStableTypes(): void
    {
        self::assertSame([], self::violations(static function (ReflectionClass $type): array {
            if (self::tiers($type) !== ['@api']) {
                return [];
            }

            // An inherited method is part of the type that callers see.
            $found = [];

            foreach ($type->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                $names = self::typeNames($method->getReturnType());

                foreach ($method->getParameters() as $parameter) {
                    $names = [...$names, ...self::typeNames($parameter->getType())];
                }

                foreach ($names as $name) {
                    if (str_starts_with($name, self::PACKAGE) && self::tiers(self::reflect($name)) !== ['@api']) {
                        $found[] = self::short($type) . '::' . $method->getName() . ' names ' . $name;
                    }
                }
            }

            return $found;
        }));
    }

    // ── Failures (§8.4) ──────────────────────────────────────────────

    #[Test]
    public function eachFailureIsAConfigurationFailureOfThePackageWithACode(): void
    {
        $failures = array_filter(self::types(), static fn (ReflectionClass $type): bool => ! $type->isInterface() && $type->isSubclassOf(Throwable::class));

        self::assertNotEmpty($failures);

        foreach ($failures as $failure) {
            self::assertTrue($failure->implementsInterface(DataStructureException::class), $failure->getName());
            self::assertTrue($failure->implementsInterface(Configuration::class), $failure->getName() . ': a wrong call is a Configuration failure');
        }

        self::assertCount(\count(DsCode::cases()), $failures, 'one class for each code');
        self::assertSame(DsCode::InvalidCapacity, InvalidCapacityException::belowOne(0)->errorCode);
    }

    #[Test]
    public function theCodesStayInTheBlockOfThePackageAndInItsReadme(): void
    {
        self::assertTrue(is_a(DsCode::class, ErrorCode::class, true));
        preg_match_all('/^\| (54\d\d) \| `(\w+)`/m', self::read('README.md'), $rows, PREG_SET_ORDER);
        $documented = array_map(static fn (array $row): string => $row[1] . ' ' . $row[2], $rows);
        $declared = [];

        foreach (DsCode::cases() as $code) {
            self::assertGreaterThanOrEqual(5400, $code->value);
            self::assertLessThanOrEqual(5499, $code->value);
            $declared[] = $code->value . ' ' . $code->name . 'Exception';
        }

        self::assertSame($declared, $documented);
    }

    // ── Dependencies (§31, §32) ──────────────────────────────────────

    #[Test]
    public function composerDeclaresTheVersionsAndOnlyTheTwoRuntimePackages(): void
    {
        $composer = self::composer();
        $extra = $composer['extra'] ?? null;
        self::assertIsArray($extra);
        $declared = $extra['kariricode'] ?? null;
        self::assertIsArray($declared);

        self::assertSame(['version' => '1.3', 'level' => 1], $declared['arfa'] ?? null);
        self::assertSame(['version' => '5.0', 'level' => 1], $declared['asvs'] ?? null);
        self::assertIsString($declared['spec'] ?? null);
        self::assertSame(['php', 'kariricode/contract', 'kariricode/exception'], array_keys(self::section($composer, 'require')));
        self::assertArrayNotHasKey('require-dev', $composer, 'kcode installs the tools at the versions of devkit.php');
        self::assertFileExists(self::ROOT . '/composer.lock');
    }

    #[Test]
    public function sourceImportsOnlyWhatComposerRequiresAndWhereItBelongs(): void
    {
        foreach (self::sources() as $type => $code) {
            preg_match_all('/\b(?:KaririCode|Psr|Symfony|Doctrine)(?:\\\\\w+)+/', self::withoutComments($code), $names);

            foreach ($names[0] as $name) {
                $allowed = str_starts_with($name . '\\', self::PACKAGE)
                    || str_starts_with($name, 'KaririCode\\Contract\\DataStructure\\') && str_contains($type, '\\Core\\')
                    || (str_starts_with($name, 'KaririCode\\Exception\\') || str_starts_with($name, 'KaririCode\\Contract\\Exception\\')) && str_contains($type, '\\Exception\\');

                self::assertTrue($allowed, $type . ' imports ' . $name . ': Core knows the contracts of the structures, and only Exception knows the base of the failures');
            }
        }
    }

    #[Test]
    public function sourceCallsOnlyFunctionsThatEveryPhpBuildHas(): void
    {
        foreach (self::sources() as $type => $code) {
            preg_match_all('/(?<![\w\\\\>:$])\\\\?([a-z_0-9]+)\(/', self::withoutComments($code), $calls);

            foreach (array_unique($calls[1]) as $name) {
                if (\function_exists($name)) {
                    self::assertContains(new ReflectionFunction($name)->getExtensionName(), self::BUNDLED, $type . ' calls ' . $name . '(): declare its extension in composer.json');
                }
            }
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────

    /**
     * @param callable(ReflectionClass<object>): list<string> $rule
     *
     * @return list<string> what the rule finds in the types of src/, sorted
     */
    private static function violations(callable $rule): array
    {
        $found = array_merge(...array_map($rule, self::types()));
        sort($found);

        return $found;
    }

    /**
     * @return list<ReflectionClass<object>>
     */
    private static function types(): array
    {
        $types = array_map(self::reflect(...), array_keys(self::sources()));
        self::assertNotEmpty($types);

        return $types;
    }

    /**
     * @return ReflectionClass<object>
     */
    private static function reflect(string $type): ReflectionClass
    {
        self::assertTrue(class_exists($type) || interface_exists($type) || trait_exists($type), $type);

        return new ReflectionClass($type);
    }

    /**
     * @return array<string, string> the code of each file of src/, by the type its path names
     */
    private static function sources(): array
    {
        $root = self::ROOT . '/src';
        $sources = [];

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file instanceof SplFileInfo && $file->getExtension() === 'php') {
                $relative = substr($file->getPathname(), \strlen($root) + 1, -4);
                $sources[self::PACKAGE . strtr($relative, '/', '\\')] = (string) file_get_contents($file->getPathname());
            }
        }

        ksort($sources);

        return $sources;
    }

    /**
     * @param ReflectionClass<object> $type
     */
    private static function short(ReflectionClass $type): string
    {
        return substr($type->getName(), \strlen(self::PACKAGE));
    }

    /**
     * @param ReflectionClass<object> $type
     *
     * @return list<ReflectionMethod> the methods the type itself writes; those of a trait or of an enum are not its own
     */
    private static function ownMethods(ReflectionClass $type): array
    {
        return array_values(array_filter(
            $type->getMethods(),
            static fn (ReflectionMethod $method): bool => $method->getDeclaringClass()->getName() === $type->getName() && $method->getFileName() === $type->getFileName(),
        ));
    }

    /**
     * @param ReflectionClass<object> $type
     *
     * @return list<ReflectionProperty> the properties the package declares; those of a vendor base or trait are not its own
     */
    private static function ownProperties(ReflectionClass $type): array
    {
        return array_values(array_filter(
            $type->getProperties(),
            static fn (ReflectionProperty $property): bool => $property->getDeclaringClass()->getName() === $type->getName()
                && ! array_any($type->getTraits(), static fn (ReflectionClass $trait): bool => $trait->hasProperty($property->getName())),
        ));
    }

    /**
     * @param ReflectionClass<object>           $type
     * @param callable(ReflectionMethod): bool $rule
     *
     * @return list<string>
     */
    private static function methodsNamed(ReflectionClass $type, callable $rule): array
    {
        return array_map(
            static fn (ReflectionMethod $method): string => self::short($type) . '::' . $method->getName(),
            array_values(array_filter(self::ownMethods($type), $rule)),
        );
    }

    /** Whether an interface of the declaring type asks for the method. */
    private static function isImposed(ReflectionMethod $method): bool
    {
        return array_any($method->getDeclaringClass()->getInterfaces(), static fn (ReflectionClass $interface): bool => $interface->hasMethod($method->getName()));
    }

    /**
     * @return list<string> the names a declared type holds
     */
    private static function typeNames(?ReflectionType $type): array
    {
        return match (true) {
            $type instanceof ReflectionNamedType => [$type->getName()],
            $type instanceof ReflectionUnionType, $type instanceof ReflectionIntersectionType => array_merge(...array_map(self::typeNames(...), $type->getTypes())),
            default => [],
        };
    }

    private static function isCollection(string $type): bool
    {
        return \in_array($type, ['array', 'iterable'], true) || is_a($type, \Traversable::class, true) || str_starts_with($type, 'KaririCode\\Contract\\DataStructure\\');
    }

    /**
     * @param ReflectionClass<object> $type
     *
     * @return list<string> the tier tags of the docblock
     */
    private static function tiers(ReflectionClass $type): array
    {
        preg_match_all('/^ \* (@(?:api|experimental|internal))\b/m', (string) $type->getDocComment(), $tiers);

        return $tiers[1];
    }

    private static function withoutComments(string $code): string
    {
        return implode('', array_map(
            static fn (PhpToken $token): string => $token->is([T_COMMENT, T_DOC_COMMENT]) ? '' : $token->text,
            PhpToken::tokenize($code),
        ));
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function composer(): array
    {
        $composer = json_decode(self::read('composer.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($composer);

        return $composer;
    }

    /**
     * @param array<array-key, mixed> $composer
     *
     * @return array<array-key, mixed>
     */
    private static function section(array $composer, string $name): array
    {
        $section = $composer[$name] ?? [];
        self::assertIsArray($section);

        return $section;
    }

    private static function read(string $file): string
    {
        $content = file_get_contents(self::ROOT . '/' . $file);
        self::assertIsString($content);

        return $content;
    }
}
