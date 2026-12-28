<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Contract\Exception\Configuration;
use KaririCode\Exception\CarriesErrorCode;

// ── Exception: ElementNotFoundException ──────────────────────────────
// A value a linked list does not hold (code 5403).
// ─────────────────────────────────────────────────────────────────────

/**
 * A linked list was asked to read or replace the element equal to a value
 * it does not hold. The value is the caller's and never reaches the
 * message (E-047); contains() lets the calling code avoid the call (§8.5).
 * It extends \OutOfRangeException, so a catch of that class keeps working.
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure on an SPL base
 * with kariricode/exception's CarriesErrorCode, code DS_5403
 * (DsCode::ElementNotFound). Its private constructor fixes the code; each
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
 * $failure = \KaririCode\DataStructure\Exception\ElementNotFoundException::noEqualElement();
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::ElementNotFound);
 * ```
 *
 * References: ADR-001; KaririCode Specification 4.8.1 §8.4; ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class ElementNotFoundException extends \OutOfRangeException implements Configuration, DataStructureException
{
    use CarriesErrorCode {
        CarriesErrorCode::__construct as private carry;
    }

    private function __construct(string $message)
    {
        $this->carry(errorCode: DsCode::ElementNotFound, message: $message);
    }

    public static function noEqualElement(): self
    {
        return new self('The list holds no element equal to the value.');
    }
}
