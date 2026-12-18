<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Conformance;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\AfterClass;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\BeforeClass;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\PostCondition;
use PHPUnit\Framework\Attributes\PreCondition;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use SplFileInfo;

/**
 * How the tests are named (Specification 4.8.0 §19.8, E-091): every test
 * method carries PHPUnit's #[Test] attribute and is named in lower camel
 * case, without the `test` prefix, by the behaviour it checks. §29.2 checks
 * the style, so a test written with the prefix fails here, and so does a
 * public method of a test case that PHPUnit would not run. A name that
 * starts with the word `tests` fails too: PHPUnit reads its first four
 * letters as the prefix.
 */
#[CoversNothing]
final class TestNamesTest extends TestCase
{
    private const string TESTS = __DIR__ . '/..';

    /** The methods PHPUnit calls around a test by their names. */
    private const array HOOKS = ['setUp', 'tearDown', 'assertPreConditions', 'assertPostConditions', 'onNotSuccessfulTest'];

    /** The attributes that make a method a hook instead of a test. */
    private const array HOOK_ATTRIBUTES = [After::class, AfterClass::class, Before::class, BeforeClass::class, PostCondition::class, PreCondition::class];

    #[Test]
    public function everyTestCarriesTheAttributeAndNoPrefix(): void
    {
        $wrong = [];
        $tests = 0;

        foreach (self::caseClasses() as $case) {
            foreach ($case->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                // A method a trait brings (a property-testing helper) is not a test the case declares.
                if ($method->isStatic() || $method->getDeclaringClass()->getName() !== $case->getName() || $method->getFileName() !== $case->getFileName() || self::isHook($method)) {
                    continue;
                }

                $name = $case->getName() . '::' . $method->getName();

                if (str_starts_with($method->getName(), 'test')) {
                    $wrong[] = $name . ': the test prefix';
                } elseif ($method->getAttributes(Test::class) === []) {
                    $wrong[] = $name . ': no #[Test]';
                } else {
                    ++$tests;
                }
            }
        }

        self::assertSame([], $wrong);
        self::assertGreaterThan(0, $tests);
    }

    private static function isHook(ReflectionMethod $method): bool
    {
        if (\in_array($method->getName(), self::HOOKS, true)) {
            return true;
        }

        foreach (self::HOOK_ATTRIBUTES as $attribute) {
            if ($method->getAttributes($attribute) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<ReflectionClass<TestCase>> every test case declared under tests/, abstract ones included
     */
    private static function caseClasses(): array
    {
        $cases = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::TESTS, RecursiveDirectoryIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            foreach (self::declaredClasses((string) file_get_contents($file->getPathname())) as $class) {
                if (class_exists($class) && is_subclass_of($class, TestCase::class)) {
                    $cases[] = new ReflectionClass($class);
                }
            }
        }

        return $cases;
    }

    /**
     * @return list<string> the classes a file declares by name; `Foo::class`
     *                      and anonymous classes are followed by no name
     */
    private static function declaredClasses(string $code): array
    {
        $tokens = token_get_all($code);
        $namespace = '';
        $classes = [];

        foreach ($tokens as $index => $token) {
            if (! \is_array($token)) {
                continue;
            }

            if ($token[0] === T_NAMESPACE) {
                $namespace = self::nameAfter($tokens, $index) . '\\';
            } elseif ($token[0] === T_CLASS && self::nameAfter($tokens, $index) !== '') {
                $classes[] = $namespace . self::nameAfter($tokens, $index);
            }
        }

        return $classes;
    }

    /**
     * @param list<array{int, string, int}|string> $tokens
     *
     * @return string the name right after the token, or '' when none follows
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
}
