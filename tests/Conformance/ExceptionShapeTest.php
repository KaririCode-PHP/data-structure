<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Conformance;

use Closure;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use SplFileInfo;
use Throwable;

/**
 * The shape of a failure class and the names of Specification 4.8.1 (§8.4,
 * §18, §29.2), over every type of src/: an exception is a final class built
 * only by its named constructors, with a private constructor and one code;
 * no named constructor takes its text, and each one reports the line that
 * called it; no method outside an exception returns one; no name
 * contradicts its declaration. What the package cannot
 * change before its next major release is listed in the constants below,
 * with the decision record that schedules it. The lists are exact: a new
 * deviation fails, and so does a listed one that no longer exists.
 */
#[CoversNothing]
final class ExceptionShapeTest extends TestCase
{
    private const string SOURCE = __DIR__ . '/../../src';

    /** Exceptions that other exceptions of the package extend until the next major release makes them final: class => why. */
    private const array OPEN_UNTIL_NEXT_MAJOR = [];

    /** Exceptions whose public constructor stays, deprecated, until the next major release. */
    private const array PUBLIC_CONSTRUCTORS = [];

    /** Exceptions that carry several codes until the next major release gives each its own class: class => codes. */
    private const array SEVERAL_CODES = [];

    /** Methods outside an exception that return one: adapters that map a caught failure at a boundary (§8.4). */
    private const array ADAPTERS = [];

    /** Names that a vendor interface, a protocol or a specification imposes (§18, E-089): name => what imposes it. */
    private const array IMPOSED_NAMES = [];

    /** Names that contradict their declarations, deprecated until the next major release renames them (E-089). */
    private const array CONTRADICTING_NAMES = [];

    /** Value objects a named constructor takes, built for the samples with their static of(), or create() when they have no of(): class => the argument. */
    private const array VALUE_SAMPLES = [];

    /** The parameter names that would let a caller write the text (§8.4, E-073). */
    private const string TEXT = '/\A(?:reason|rule|message|text|detail|details|requirement|description|why|hint|explanation)\z/';

    /** The names that ask a question (§18). */
    private const string QUESTION = '/^(?:is|has|can|should|was|needs)[A-Z]/';

    #[Test]
    public function everyExceptionIsFinal(): void
    {
        $open = [];

        foreach (self::exceptions() as $type) {
            if (! $type->isFinal()) {
                $open[] = $type->getName();
            }
        }

        self::assertSame(self::sorted(array_keys(self::openUntilNextMajor())), self::sorted($open));
    }

    #[Test]
    public function aConstructorIsPrivateUnlessItIsDeprecatedUntilTheNextMajor(): void
    {
        $public = [];

        foreach (self::exceptions() as $type) {
            $constructor = $type->getConstructor();
            $own = $constructor !== null && $constructor->getDeclaringClass()->getName() === $type->getName();

            if ($own && $constructor->isPrivate()) {
                continue;
            }

            // A constructor inherited from the package's own base is deprecated there until the next major release.
            $public[] = $type->getName();
            self::assertTrue(str_contains((string) $constructor?->getDocComment(), '@deprecated'), $type->getName() . ': a private constructor, or one deprecated until the next major release');
        }

        self::assertSame(self::sorted(self::PUBLIC_CONSTRUCTORS), self::sorted($public));
    }

    #[Test]
    public function eachExceptionCarriesOneCode(): void
    {
        $several = [];

        foreach (self::exceptions() as $type) {
            $codes = [];

            foreach (self::namedConstructors($type) as $method) {
                $exception = self::build($method);

                if ($exception !== null) {
                    $codes[] = $exception->getCode();
                }
            }

            self::assertNotSame([], $codes, $type->getName() . ': no named constructor could be built with sample arguments');
            $codes = array_values(array_unique($codes));
            sort($codes);

            if (\count($codes) > 1) {
                $several[$type->getName()] = $codes;
            }
        }

        ksort($several);
        $expected = self::SEVERAL_CODES;
        ksort($expected);
        self::assertSame($expected, $several);
    }

    #[Test]
    public function noNamedConstructorTakesItsText(): void
    {
        $found = [];

        foreach (self::exceptions() as $type) {
            foreach (self::namedConstructors($type) as $method) {
                if (str_contains((string) $method->getDocComment(), '@deprecated')) {
                    continue; // removed in the next major release, with the text it takes
                }

                foreach ($method->getParameters() as $parameter) {
                    if (preg_match(self::TEXT, $parameter->getName()) === 1) {
                        $found[] = $type->getName() . '::' . $method->getName() . '($' . $parameter->getName() . ')';
                    }
                }
            }
        }

        self::assertSame([], $found);
    }

    #[Test]
    public function eachNamedConstructorReportsTheLineThatCallsIt(): void
    {
        $elsewhere = [];

        foreach (self::exceptions() as $type) {
            if (! self::reportsTheCaller($type)) {
                continue; // a base that records the line of `new`, as PHP does
            }

            foreach (self::namedConstructors($type) as $method) {
                $arguments = self::arguments($method);

                if ($arguments === null) {
                    continue;
                }

                // A closure of the method leaves the frame a direct call leaves: the static call, from this line.
                $construct = $method->getClosure(null);
                [$built, $line] = [$construct(...$arguments), __LINE__];
                self::assertInstanceOf(Throwable::class, $built);

                if ($built->getFile() !== __FILE__ || $built->getLine() !== $line) {
                    $elsewhere[] = $type->getName() . '::' . $method->getName();
                }
            }
        }

        self::assertSame([], $elsewhere, 'a named constructor runs `new self` itself, so kariricode/exception reports the throw site (§8.4, E-074)');
    }

    #[Test]
    public function noMethodOutsideAnExceptionReturnsOne(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            if ($type->isSubclassOf(Throwable::class)) {
                continue;
            }

            foreach ($type->getMethods() as $method) {
                $returns = $method->getReturnType();

                if ($method->getDeclaringClass()->getName() === $type->getName()
                    && $returns instanceof ReflectionNamedType
                    && ! $returns->isBuiltin()
                    && is_a($returns->getName(), Throwable::class, allow_string: true)) {
                    $found[] = $type->getName() . '::' . $method->getName();
                }
            }
        }

        self::assertSame(self::sorted(self::ADAPTERS), self::sorted($found));
    }

    #[Test]
    public function namesDoNotContradictTheirDeclarations(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            foreach ($type->getMethods() as $method) {
                if ($method->getDeclaringClass()->getName() !== $type->getName()) {
                    continue;
                }

                $returns = (string) $method->getReturnType();
                $contradicts = match (true) {
                    preg_match(self::QUESTION, $method->getName()) === 1 => ! \in_array($returns, ['bool', '?bool'], true),
                    preg_match('/^(?:get|to|as)[A-Z]/', $method->getName()) === 1 => \in_array($returns, ['', 'void', 'never'], true),
                    preg_match('/^set[A-Z]/', $method->getName()) === 1 => ! \in_array($returns, ['void', 'self', 'static', $type->getName()], true),
                    default => false,
                };

                if ($contradicts) {
                    $found[] = $type->getName() . '::' . $method->getName();
                }
            }

            foreach ($type->getProperties() as $property) {
                if ($property->getDeclaringClass()->getName() === $type->getName()
                    && preg_match(self::QUESTION, $property->getName()) === 1
                    && ! \in_array((string) $property->getType(), ['bool', '?bool'], true)) {
                    $found[] = $type->getName() . '::$' . $property->getName();
                }
            }
        }

        $known = [...array_keys(self::IMPOSED_NAMES), ...self::CONTRADICTING_NAMES];
        self::assertSame(self::sorted($known), self::sorted($found));
    }

    /**
     * @param ReflectionClass<Throwable> $type
     *
     * @return list<ReflectionMethod> the public static methods that build the exception
     */
    private static function namedConstructors(ReflectionClass $type): array
    {
        return array_values(array_filter(
            $type->getMethods(ReflectionMethod::IS_STATIC | ReflectionMethod::IS_PUBLIC),
            static fn (ReflectionMethod $method): bool => $method->isStatic() && $method->isPublic()
                && $method->getDeclaringClass()->getName() === $type->getName()
                && \in_array((string) $method->getReturnType(), ['self', 'static', $type->getName()], true),
        ));
    }

    /** The exception a named constructor builds from sample arguments, or null when a parameter has no sample. */
    private static function build(ReflectionMethod $method): ?Throwable
    {
        $arguments = self::arguments($method);

        if ($arguments === null) {
            return null;
        }

        $built = $method->invokeArgs(null, $arguments);
        self::assertInstanceOf(Throwable::class, $built);

        return $built;
    }

    /**
     * Sample arguments for a named constructor, or null when a parameter has
     * no sample.
     *
     * @return list<mixed>|null
     */
    private static function arguments(ReflectionMethod $method): ?array
    {
        $arguments = [];

        foreach ($method->getParameters() as $parameter) {
            $sample = self::sample($parameter);

            if ($sample === null) {
                return null;
            }

            $arguments[] = $sample();
        }

        return $arguments;
    }

    /**
     * Whether the base of the exception reports the line that called its
     * named constructor (kariricode/exception 2.0.6).
     *
     * @param ReflectionClass<Throwable> $type
     */
    private static function reportsTheCaller(ReflectionClass $type): bool
    {
        for ($class = $type; $class !== false; $class = $class->getParentClass()) {
            foreach ($class->getTraits() as $trait) {
                if ($trait->hasMethod('pointAtCaller')) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return (Closure(): mixed)|null
     */
    private static function sample(ReflectionParameter $parameter): ?Closure
    {
        if ($parameter->isDefaultValueAvailable()) {
            return static fn (): mixed => $parameter->getDefaultValue();
        }

        $type = $parameter->getType();

        if ($type instanceof \ReflectionUnionType) {
            $type = $type->getTypes()[0]; // the first member of the union stands for it
        }

        if (! $type instanceof ReflectionNamedType) {
            return $type === null ? static fn (): string => 'sample' : null;
        }

        if ($type->allowsNull()) {
            return static fn (): mixed => null;
        }

        $name = $type->getName();

        return match (true) {
            $name === 'string', $name === 'mixed' => static fn (): string => 'sample',
            $name === 'int' => static fn (): int => 1,
            $name === 'float' => static fn (): float => 1.0,
            $name === 'bool' => static fn (): bool => false,
            $name === 'array' => self::listOf($parameter),
            enum_exists($name) => self::firstCase($name),
            $name === Throwable::class, $name === \Exception::class => static fn (): Throwable => new \RuntimeException('sample'),
            $name === \Error::class => static fn (): Throwable => new \Error('sample'),
            class_exists($name) && is_a($name, Throwable::class, allow_string: true) && new ReflectionClass($name)->isInternal()
                => static fn (): object => new ReflectionClass($name)->newInstance('sample'),
            (class_exists($name) || interface_exists($name)) && is_a($name, Throwable::class, allow_string: true) => self::packageFailure($name),
            \array_key_exists($name, self::valueSamples()) => static fn (): mixed => new \ReflectionMethod($name, method_exists($name, 'of') ? 'of' : 'create')->invoke(null, self::valueSamples()[$name]),
            class_exists($name) && self::builtFromBuiltins($name) => static fn (): object => new ReflectionClass($name)->newInstanceArgs(self::builtinArguments($name)),
            default => null,
        };
    }

    /**
     * A value object a failure carries, whose constructor takes only builtin
     * values and enum cases (an empty result, a response with a status).
     *
     * @param class-string $class
     */
    private static function builtFromBuiltins(string $class): bool
    {
        $reflection = new ReflectionClass($class);

        return $reflection->isInstantiable() && array_all(
            $reflection->getConstructor()?->getParameters() ?? [],
            static fn (ReflectionParameter $parameter): bool => $parameter->isOptional()
                || ($parameter->getType() instanceof ReflectionNamedType
                    && ($parameter->getType()->isBuiltin() || $parameter->getType()->allowsNull() || enum_exists($parameter->getType()->getName()))),
        );
    }

    /**
     * @param class-string $class
     *
     * @return list<mixed> a sample for each required parameter of its constructor
     */
    private static function builtinArguments(string $class): array
    {
        $arguments = [];

        foreach (new ReflectionClass($class)->getConstructor()?->getParameters() ?? [] as $parameter) {
            if ($parameter->isOptional()) {
                break;
            }

            $arguments[] = self::sample($parameter)?->__invoke();
        }

        return $arguments;
    }

    /**
     * @return array<string, string> OPEN_UNTIL_NEXT_MAJOR, typed so that an empty list does not read as array{}
     */
    private static function openUntilNextMajor(): array
    {
        return self::OPEN_UNTIL_NEXT_MAJOR;
    }

    /**
     * @return array<string, mixed> VALUE_SAMPLES, typed so that an empty list does not read as array{}
     */
    private static function valueSamples(): array
    {
        return self::VALUE_SAMPLES;
    }

    /**
     * @return Closure(): array<mixed> an empty array; one failure when the docblock asks for a list of them; one string when it asks for a non-empty list of strings
     */
    private static function listOf(ReflectionParameter $parameter): Closure
    {
        $doc = (string) $parameter->getDeclaringFunction()->getDocComment();
        $name = $parameter->getName();

        if (preg_match('/@param\s+(?:non-empty-)?(?:list|array)<\\\\?Throwable>\s+\$' . $name . '\b/', $doc) === 1) {
            return static fn (): array => [new \RuntimeException('sample')];
        }

        if (preg_match('/@param\s+non-empty-(?:list|array)<string>\s+\$' . $name . '\b/', $doc) === 1) {
            return static fn (): array => ['sample'];
        }

        return static fn (): array => [];
    }

    /**
     * @return (Closure(): Throwable)|null a failure of src/ of the given type, built by the first of its named constructors that takes no failure of its own
     */
    private static function packageFailure(string $type): ?Closure
    {
        foreach (self::exceptions() as $candidate) {
            if (! is_a($candidate->getName(), $type, allow_string: true)) {
                continue;
            }

            foreach (self::namedConstructors($candidate) as $method) {
                $own = array_filter(
                    $method->getParameters(),
                    static fn (ReflectionParameter $parameter): bool => ! $parameter->isDefaultValueAvailable()
                        && $parameter->getType() instanceof ReflectionNamedType
                        && ! $parameter->getType()->isBuiltin()
                        && is_a($parameter->getType()->getName(), Throwable::class, allow_string: true),
                );

                if ($own === []) {
                    return static fn (): Throwable => self::build($method) ?? new \RuntimeException('sample');
                }
            }
        }

        return null;
    }

    /**
     * @return (Closure(): mixed)|null the first case of an enum, or null when it has none
     */
    private static function firstCase(string $enum): ?Closure
    {
        $cases = enum_exists($enum) ? new \ReflectionEnum($enum)->getCases() : [];

        return $cases === [] ? null : static fn (): mixed => $cases[0]->getValue();
    }

    /**
     * @return list<ReflectionClass<Throwable>> the concrete exceptions src/ declares
     */
    private static function exceptions(): array
    {
        return array_values(array_filter(
            self::types(),
            static fn (ReflectionClass $type): bool => $type->isSubclassOf(Throwable::class) && ! $type->isAbstract() && ! $type->isInterface(),
        ));
    }

    /**
     * @return list<ReflectionClass<object>> every class, interface, trait and enum src/ declares
     */
    private static function types(): array
    {
        $types = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::SOURCE, RecursiveDirectoryIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            foreach (self::declared((string) file_get_contents($file->getPathname())) as $name) {
                if (class_exists($name) || interface_exists($name) || trait_exists($name) || enum_exists($name)) {
                    $types[] = new ReflectionClass($name);
                }
            }
        }

        return $types;
    }

    /**
     * @return list<string> the types a file declares by name
     */
    private static function declared(string $code): array
    {
        $tokens = token_get_all($code);
        $namespace = '';
        $names = [];

        foreach ($tokens as $index => $token) {
            if (! \is_array($token)) {
                continue;
            }

            if ($token[0] === T_NAMESPACE) {
                $namespace = self::nameAfter($tokens, $index) . '\\';
            } elseif (\in_array($token[0], [T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM], true) && self::nameAfter($tokens, $index) !== '') {
                $names[] = $namespace . self::nameAfter($tokens, $index);
            }
        }

        return $names;
    }

    /**
     * @param array<int, array{int, string, int}|string> $tokens
     */
    private static function nameAfter(array $tokens, int $index): string
    {
        $next = $index + 1;

        while (isset($tokens[$next]) && \is_array($tokens[$next]) && $tokens[$next][0] === T_WHITESPACE) {
            ++$next;
        }

        $token = $tokens[$next] ?? '';

        return \is_array($token) && \in_array($token[0], [T_STRING, T_NAME_QUALIFIED], true) ? $token[1] : '';
    }

    /**
     * @param array<array-key, string> $names
     *
     * @return list<string>
     */
    private static function sorted(array $names): array
    {
        $names = array_values($names);
        sort($names);

        return $names;
    }
}
