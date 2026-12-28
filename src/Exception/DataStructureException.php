<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Exception;

use KaririCode\Exception\ErrorCode;
use Throwable;

// ── Exception: DataStructureException ────────────────────────────────
// What every exception of the package has in common.
// ─────────────────────────────────────────────────────────────────────

/**
 * Catches every failure of the package in one place. Each exception is a
 * kariricode/contract Configuration failure: a call the calling code got
 * wrong, or a defect of the package itself; none is a request's caller's
 * to fix (E-076).
 *
 * Preconditions: none.
 *
 * Thread-safety: an interface.
 *
 * Side effects: none.
 *
 * Example:
 *
 * ```php
 * $list = new \KaririCode\DataStructure\Core\Collection\ArrayList();
 * $caught = false;
 * try {
 *     $list->get(0);
 * } catch (\KaririCode\DataStructure\Exception\DataStructureException $failure) {
 *     $caught = $failure->errorCode === \KaririCode\DataStructure\Exception\DsCode::IndexOutOfRange;
 * }
 * assert($caught);
 * ```
 *
 * References: ADR-001.
 *
 * @see https://github.com/KaririCode-PHP/exception/blob/main/CODE-BLOCKS.md
 *
 * @api
 */
interface DataStructureException extends Throwable
{
    public ErrorCode $errorCode { get; }
}
