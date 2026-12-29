# ADR-003 — Each Structure Keeps Its Own Entries

**Status:** Accepted (2.1.0)
**Date:** 2026-12-29 (records a decision of 2.1.0, 2026-12-28)

## Context

In 2.0.1 three operations mixed or lost entries:

- `HashMap` kept only the `spl_object_hash()` of a key object. PHP gives the
  hash of a freed object to a new one, which then found the entry of the old
  key, and `put()` replaced it.
- A clone of a `TreeMap` or a `TreeSet` shared its nodes with the original. A
  write to one of them changed the other.
- `BinaryHeap::insert()` put the element in place of the one at that index.

## Decision

- `HashMap` keeps a key object until its entry is removed. The key objects are
  part of its state, so `serialize()` writes them, and fails when PHP cannot
  serialize one, such as a closure.
- `TreeMap` and `TreeSet` copy their nodes in a public `__clone()`. Keys and
  values that are objects stay the same objects.
- `insert()` adds the element at the end, as `add()` does, and the heap order
  decides its place. An index out of range is refused as before (5402).

## Consequences

- A key object stays in memory as long as its entry. A process that runs for a
  long time removes the entries that it no longer needs.
- A map that an application serializes has integers or strings as keys: after
  `unserialize()` the hashes of key objects are stale.
- A clone of a tree costs O(n).
- A subclass of `TreeMap` or `TreeSet` that declares `__clone()` makes it public
  and calls `parent::__clone()`. PHP does not load one with a private or
  protected `__clone()`.
- To replace an element of a heap, an application calls `remove()` and `add()`.

## Alternatives Considered

- **Wait for 3.0.** Rejected: KaririCode Specification 4.11.0 §32.3 does not
  allow a minor version to narrow what it accepts, but until 3.0 a map could
  give the value of another key, and a write to a clone or `insert()` could lose
  entries. The three changes are therefore exceptions of this package, to
  correct wrong results, and the README names them under *Compatibility*.

## References

- KaririCode Specification 4.11.0 §32.3.
- PHP manual: `spl_object_hash()`, `__clone()`.
