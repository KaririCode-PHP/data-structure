<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\ConfigurationException;

// ── Exception: InvalidKeyTypeException ───────────────────────────────
// A key of a type the structure does not take (code 5401).
// ─────────────────────────────────────────────────────────────────────

/**
 * A list was given an index, or a map a key, of a type it does not take.
 * The calling code chose the key, so it is misuse of the API (E-076); the
 * key's type is typed data, and the key itself never reaches the message
 * (E-047).
 *
 * One final class per failure (KaririCode Specification 4.8.1 §8.4,
 * ADR-001): a kariricode/contract Configuration failure, code DS_5401
 * (DsCode::InvalidKeyType). Its private constructor fixes the code; each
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
 * $failure = \KaririCode\DataStructure\Exception\InvalidKeyTypeException::notScalarOrObject('array');
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::InvalidKeyType);
 * ```
 *
 * References: ADR-001; KaririCode Specification 4.8.1 §8.4; ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
final class InvalidKeyTypeException extends ConfigurationException implements DataStructureException
{
    /** The type of the key given, as get_debug_type() names it. */
    public private(set) string $type = '';

    private function __construct(string $message)
    {
        parent::__construct(errorCode: DsCode::InvalidKeyType, message: $message);
    }

    public static function notIntOrString(string $type): self
    {
        $failure = new self('An index or a key of this structure must be an integer or a string.');
        $failure->type = $type;

        return $failure;
    }

    public static function notScalarOrObject(string $type): self
    {
        $failure = new self('A key of a HashMap must be a scalar or an object.');
        $failure->type = $type;

        return $failure;
    }
}
