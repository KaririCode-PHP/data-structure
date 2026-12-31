<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\CodeBlock;
use KaririCode\Exception\ErrorCode;
use Override;

// ── Exception: DsCode ────────────────────────────────────────────────
// The codes of block DS 5400–5499 in kariricode/exception's registry.
// ─────────────────────────────────────────────────────────────────────

/**
 * Every code the package throws. 5400–5469 are calls the calling code got
 * wrong: a capacity, a key, an index, a value or a node the structure does
 * not take there; 5470–5499 are invariants of the structures themselves,
 * which no call can break without a defect of the package. A code is
 * stable: a case is never renumbered or reused (registry rule 4).
 *
 * Preconditions: none.
 *
 * Thread-safety: an enum.
 *
 * Side effects: none.
 *
 * Example:
 *
 * ```php
 * $code = \KaririCode\DataStructure\Exception\DsCode::IndexOutOfRange;
 * assert($code->value === 5402);
 * ```
 *
 * References: ADR-001; kariricode/exception, CODE-BLOCKS.md.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
enum DsCode: int implements ErrorCode
{
    case InvalidCapacity = 5400;
    case InvalidKeyType = 5401;
    case IndexOutOfRange = 5402;
    case ElementNotFound = 5403;
    case RootReplacement = 5404;
    case InvalidHeapType = 5405;
    case BrokenInvariant = 5470;

    #[Override]
    public static function prefix(): string
    {
        return 'DS';
    }

    #[Override]
    public static function block(): CodeBlock
    {
        return new CodeBlock(5400, 5499);
    }
}
