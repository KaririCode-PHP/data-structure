<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\ConfigurationException;

// ── Exception: InvalidCapacityException ──────────────────────────────
// A queue capacity below one (code 5400).
// ─────────────────────────────────────────────────────────────────────

/**
 * A circular queue or deque was built with an initial capacity below one.
 * The calling code chose the capacity, so only a change of that code fixes
 * it (E-076); the capacity is typed data.
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure, code DS_5400
 * (DsCode::InvalidCapacity). Its private constructor fixes the code; each
 * named constructor states one rule.
 *
 * Preconditions: built only by its named constructors; a message states
 * the rule and never repeats a value a client supplied (E-047).
 *
 * Thread-safety: an exception, created per failure.
 *
 * Side effects: none.
 *
 * Example:
 *
 * ```php
 * $failure = \KaririCode\DataStructure\Exception\InvalidCapacityException::belowOne(0);
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::InvalidCapacity);
 * ```
 *
 * References: ADR-001 (one class per failure); KaririCode Specification
 * 4.8.1 §8.4; ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class InvalidCapacityException extends ConfigurationException implements DataStructureException
{
    /** The capacity given. */
    public private(set) int $capacity = 0;

    private function __construct(string $message)
    {
        parent::__construct(errorCode: DsCode::InvalidCapacity, message: $message);
    }

    public static function belowOne(int $capacity): self
    {
        $failure = new self('The initial capacity must be at least 1.');
        $failure->capacity = $capacity;

        return $failure;
    }
}
