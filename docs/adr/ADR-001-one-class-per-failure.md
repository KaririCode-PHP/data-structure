# ADR-001 — One Final Class per Failure

**Status:** Accepted (2.0.0)
**Date:** 2026-12-18

## Context

Up to 1.2.1 the structures threw bare SPL exceptions with no code:
`\OutOfRangeException` for a missing index or value, `\InvalidArgumentException`
for a key of the wrong type or a capacity below one, `\RuntimeException` for a
root node asked to replace itself, `\TypeError` for a `TreeMap` key that is
not an array key, and `\LogicException` for a red-black invariant. Some
messages repeated the caller's key (`Key not found: …`).

KaririCode Specification 4.8.1 §8.4 asks for one `final` class per failure
(E-073, E-074): on a kariricode/exception base or an SPL exception that
implements its family, built only by named constructors that take no text,
with a code from the block the registry gives the component and typed data
instead of values in the message (E-047). The family says who must act
(E-075, E-076).

## Decision

- The package claims block DS 5400–5499 in kariricode/exception's
  CODE-BLOCKS.md: 5400–5469 for calls the calling code got wrong, 5470–5499
  for invariants of the structures.
- Six final classes, one per case of `DsCode`, all `Configuration`
  failures: the structures are called by code, never by a request's caller
  directly, so a wrong capacity, key, index, value or node is misuse that
  only a change of the calling code fixes, and a broken invariant is a
  defect of the package.
- Each class keeps the SPL type its 1.x failure had wherever one fits, so a
  `catch` of it keeps working: `InvalidCapacityException`,
  `InvalidKeyTypeException` and `RootReplacementException` extend
  kariricode/exception's `ConfigurationException`, an
  `\InvalidArgumentException`; `IndexOutOfRangeException` and
  `ElementNotFoundException` extend `\OutOfRangeException`, and
  `BrokenInvariantException` extends `\LogicException`, the three with
  kariricode/exception's `CarriesErrorCode`.
- `DataStructureException` takes every failure, with `$errorCode` typed as
  kariricode/exception's `ErrorCode`.
- The index, the capacity and the type of a key are typed data; a key or a
  value never reaches a message.

## Consequences

- A `catch (\RuntimeException)` around `replaceWith()` and a
  `catch (\TypeError)` around a `TreeMap` key no longer match: the README's
  "Upgrading from 1.x" says what to catch.
- `ArrayList::get()` with a key that is neither an integer nor a string
  fails as `InvalidKeyTypeException`, as `set()` already did, not as out of
  range; a `LinkedList` value it does not hold fails as
  `ElementNotFoundException`, apart from an index it does not reach.
- `ExceptionShapeTest` and `NamedConstructorsTest` keep the shape and every
  named constructor's code, family, message and data on every run.

## Alternatives Considered

- **kariricode/exception bases for every class.** Rejected where a 1.x
  caller catches an SPL type the base does not extend:
  `\OutOfRangeException` and `\LogicException`.
- **`NotFound` for a missing index or value.** Rejected: `NotFound` is a
  fault of a request's caller; a structure only meets the calling code,
  which can ask `contains()` or `size()` first (§8.5).

## References

- KaririCode Specification 4.8.1 §8.4, §8.5, E-047, E-073 … E-076.
- kariricode/exception, CODE-BLOCKS.md and `CarriesErrorCode`.
