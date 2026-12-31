<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\ConfigurationException;

/**
 * A heap was configured with an unsupported ordering type (DS_5405).
 *
 * Preconditions: Created by the named constructor when the type is not min or max.
 * Thread-safety: An exception created per failure.
 * Side effects: None.
 *
 * Example:
 * ```php
 * $failure = \KaririCode\DataStructure\Exception\InvalidHeapTypeException::unsupported();
 * assert($failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::InvalidHeapType);
 * ```
 *
 * References: ADR-001; KaririCode Specification 4.12.0 §8.4.
 *
 * @api
 */
final class InvalidHeapTypeException extends ConfigurationException implements DataStructureException
{
    private function __construct(string $message)
    {
        parent::__construct(errorCode: DsCode::InvalidHeapType, message: $message);
    }

    public static function unsupported(): self
    {
        return new self("The heap type must be 'min' or 'max'.");
    }
}
