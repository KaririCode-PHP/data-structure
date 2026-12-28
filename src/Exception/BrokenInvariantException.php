<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Contract\Exception\Configuration;
use KaririCode\Exception\CarriesErrorCode;

// ── Exception: BrokenInvariantException ──────────────────────────────
// A red-black invariant of TreeMap that does not hold (code 5470).
// ─────────────────────────────────────────────────────────────────────

/**
 * A rotation or a rebalancing of TreeMap met a tree that breaks a
 * red-black invariant. No call of the public API can build such a tree, so
 * this is a defect of the package that only a change of its code fixes
 * (E-076). It extends \LogicException, so a catch of that class keeps
 * working.
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure on an SPL base
 * with kariricode/exception's CarriesErrorCode, code DS_5470
 * (DsCode::BrokenInvariant). Its private constructor fixes the code; each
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
 * $failure = \KaririCode\DataStructure\Exception\BrokenInvariantException::rotationWithoutRightChild();
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::BrokenInvariant);
 * ```
 *
 * References: ADR-001; Cormen et al., "Introduction to Algorithms",
 * chapter 13 (red-black trees); KaririCode Specification 4.8.1 §8.4;
 * ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class BrokenInvariantException extends \LogicException implements Configuration, DataStructureException
{
    use CarriesErrorCode {
        CarriesErrorCode::__construct as private carry;
    }

    private function __construct(string $message)
    {
        $this->carry(errorCode: DsCode::BrokenInvariant, message: $message);
    }

    public static function rotationWithoutRightChild(): self
    {
        return new self('A left rotation needs a right child.');
    }

    public static function rotationWithoutLeftChild(): self
    {
        return new self('A right rotation needs a left child.');
    }

    public static function redNodeWithoutParent(): self
    {
        return new self('A red node has no parent.');
    }

    public static function doublyBlackNodeWithoutSibling(): self
    {
        return new self('A doubly black node has no sibling.');
    }
}
