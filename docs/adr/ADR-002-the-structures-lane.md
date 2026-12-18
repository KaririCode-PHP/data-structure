# ADR-002 — The Structures Lane

**Status:** Accepted (2.0.0)
**Date:** 2026-12-18

## Context

Applications use these structures while they serve requests: a map of
items, a heap of jobs by priority, a queue of events. Specification 4.8.1
§13.4 (E-078) asks a component on the request path for instruction lanes:
a script whose instructions Devkit counts under Valgrind in the `opcache`
and `jit` modes, against a committed baseline, with a tolerance of 1%.
Instructions, unlike time, do not move with the load of the machine.

## Decision

- One lane, `data-structure-ops` (`tools/quality/lane-structures.php`): a
  pass builds each structure afresh and runs it over the same 256 integer
  keys, in a permutation fixed before the passes. The two maps take every
  key, are read for each and lose half; the tree set takes and checks every
  key; the heap takes every key and gives them back in order; the list and
  the queue take and give back every key.
- The lane checks its own total, so a structure that stops doing its work
  fails the lane instead of getting cheaper.
- `devkit.php` declares the lane; `composer perf-cachegrind` runs it, and
  `tools/quality/devkit-instructions.json` holds the baseline, measured on
  PHP 8.4.28: 12,963,970 instructions per pass with `opcache` and
  13,096,303 with `jit`.

## Consequences

- A change that adds work to an operation of a structure fails the lane
  until its baseline is updated in the same pull request.
- CI does not run the lane: it needs Valgrind and the PHP build of the
  baseline. `composer perf-cachegrind` repeats it locally.

## Alternatives Considered

- **One lane per structure.** Rejected for now: one lane over the common
  operations catches a regression in any of them, at one baseline to keep.
- **Time measurements in CI.** Rejected: shared runners make time noisy;
  instruction counts are not.

## References

- KaririCode Specification 4.8.1 §13.4, E-078.
- KaririCode Devkit 1.9.0, `perf:cachegrind`.
- ADR-001 (one class per failure).
