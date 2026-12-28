<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Contract\Exception\Configuration;
use KaririCode\Exception\CarriesErrorCode;

// ── Exception: IndexOutOfRangeException ──────────────────────────────
// An index where the structure holds no element (code 5402).
// ─────────────────────────────────────────────────────────────────────

/**
 * A list or a heap was asked for, or to change, an index where it holds no
 * element. The calling code chose the index; contains() and size() let it
 * avoid the call (§8.5). It extends \OutOfRangeException, so a catch of
 * that class keeps working.
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure on an SPL base
 * with kariricode/exception's CarriesErrorCode, code DS_5402
 * (DsCode::IndexOutOfRange). Its private constructor fixes the code; each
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
 * $failure = \KaririCode\DataStructure\Exception\IndexOutOfRangeException::noElementAt(3);
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::IndexOutOfRange);
 * ```
 *
 * References: ADR-001; KaririCode Specification 4.8.1 §8.4; ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class IndexOutOfRangeException extends \OutOfRangeException implements Configuration, DataStructureException
{
    use CarriesErrorCode {
        CarriesErrorCode::__construct as private carry;
    }

    /** The index given. */
    public private(set) int|string $index = 0;

    private function __construct(string $message)
    {
        $this->carry(errorCode: DsCode::IndexOutOfRange, message: $message);
    }

    public static function noElementAt(int|string $index): self
    {
        $failure = new self('The structure holds no element at the index.');
        $failure->index = $index;

        return $failure;
    }
}
