<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\ConfigurationException;

// ── Exception: RootReplacementException ──────────────────────────────
// A root node asked to replace itself (code 5404).
// ─────────────────────────────────────────────────────────────────────

/**
 * A tree node without a parent was asked to replace itself with another
 * node: only a node with a parent can be replaced in place. The calling
 * code made the call, so it is misuse of the API (E-076).
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure, code DS_5404
 * (DsCode::RootReplacement). Its private constructor fixes the code; each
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
 * $failure = \KaririCode\DataStructure\Exception\RootReplacementException::withoutParent();
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::RootReplacement);
 * ```
 *
 * References: ADR-001; KaririCode Specification 4.8.1 §8.4; ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class RootReplacementException extends ConfigurationException implements DataStructureException
{
    private function __construct(string $message)
    {
        parent::__construct(errorCode: DsCode::RootReplacement, message: $message);
    }

    public static function withoutParent(): self
    {
        return new self('A node without a parent cannot be replaced; replace the root of its tree instead.');
    }
}
