# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package
follows [Semantic Versioning](https://semver.org/). Releases before 1.2.0 are
described on the [GitHub releases page](https://github.com/KaririCode-PHP/data-structure/releases).

## [Unreleased] — next major (3.0.0)

### Changed

- **Breaking:** BinaryHeap rejects any type except `min` and `max` with
  `InvalidHeapTypeException` (DS_5405), rather than silently choosing max.
- **Breaking:** Failed heap insertion no longer retains the attempted element.

### Fixed

- Preserve heap storage when a comparison throws during add, insert, poll or remove.
  Comparisons are planned before writes, without copying the entire heap.

### Documentation

- Accept ADR-004: object keys are live-map identities, not portable identifiers.
  Use explicit scalar identifiers and values for persistence.

## [2.2.0] — 2026-12-30

### Added

- `items()` in every structure that has `getItems()`: `ArrayList`, `LinkedList`,
  `ArrayStack`, `ArrayQueue`, `ArrayDeque`, `TreeMap` and `TreeSet`. It is the name
  that `Structural\Collection` has in kariricode/contract 3.0.
- The package accepts kariricode/contract 3.0 next to 2.x: the constraint is
  `^2.0 || ^3.0`, and `addAll()` reads a collection that has either name. With
  Contract 3.0, Composer installs kariricode/exception 3.1 or later, the first
  release that accepts it.

  **Upgrade note:** Composer may now install Contract 3.0, which removes 25 types
  and renames four queries. If your own code implements or calls the interfaces of
  kariricode/contract, require the major version you need in your `composer.json`,
  for example `"kariricode/contract": "^2.18"`. The steps to move are in
  [Upgrade to Contract 3.0](https://github.com/KaririCode-PHP/contract/blob/v2.18.0/README.md#upgrade-to-contract-30).

### Changed

- The package declares KaririCode Specification 4.12.0 (`extra.kariricode.spec`),
  and its quality record is
  [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

### Deprecated

- `getItems()` of the same structures: use `items()`. It gives the same array, raises
  no notice at run time, and stays until 3.0.0.

  **Upgrade note:** replace the calls to `getItems()`. A subclass that overrides
  `getItems()` overrides `items()` instead: the `foreach` of a `TreeMap` now reads
  `items()`. A subclass that already has a method named `items()` has to make it
  public and not static, with the return type `array` and no required argument, or PHP
  refuses to load the class. The method also has to give every element, because
  `getItems()`, `addAll()` and the `foreach` of a `TreeMap` now read it, and to get them
  from `parent::items()`: one that calls `getItems()`, which worked in 2.1.0, calls
  itself until PHP stops with a fatal error. See
  [From getItems() to items()](README.md#from-getitems-to-items).

### Documentation

- The README, under *Compatibility*, and the new ADR-003 name what 2.1.0 does in
  another way than 2.0.1 as exceptions to the compatibility promise: `HashMap` keeps
  its key objects, so `serialize()` fails when one cannot be serialized; a clone of a
  `TreeMap` or a `TreeSet` has its own entries; and `BinaryHeap::insert()` replaces no
  element.
- SECURITY.md says why each runtime dependency is needed, where CI runs the audits,
  and that the release has the SBOM.

## [2.1.0] — 2026-12-28

### Fixed

- A cloned `TreeMap` or `TreeSet` is independent of the original. Before, both
  shared their nodes, and a write to one changed the other or lost its entries.
  A subclass that declares its own `__clone()` must make it public and call the
  one of its parent.
- `HashMap` keeps a key object alive while its entry exists, so a new object no
  longer finds the entry of a key that was freed. `serialize()` of a map now
  writes its key objects too, and fails when one cannot be serialized.
- `BinaryHeap::insert()` keeps the element that already held the index, so the
  heap grows by one, and loses none when a `compareTo()` throws. Before, the new
  element replaced it.

### Security

- Record the maintainer-approved risk-based vulnerability remediation targets (ASVS 5.0 V15.1.1).

- Execute the existing fault-injection and rejection controls as the explicit
  `fail-closed` security group in the Composer security gate.

### Changed

- **`kariricode/exception` ^3.0 is required.** 2.x is no longer accepted, because its support ends.
  Exception 3.0 changes no class, family, code or message of the exceptions of this package. Only code that
  uses `InvalidCodeBlockException`, `InvalidErrorCodeTableException` or `InvalidFailureException` of
  `kariricode/exception` may have to change: 3.0 replaces the last two by six classes, and every one is
  built by a named constructor. See its
  [upgrade guide](https://github.com/KaririCode-PHP/exception/blob/main/UPGRADE.md#upgrading-from-2x-to-30).
- Adopt KaririCode DevKit 1.15.0 and its first-party cognitive complexity checks; preserve the existing quality thresholds and all other toolchain lock records.
- `dev-main` is an alias of `2.x-dev`, so it satisfies `^2.0`. It said `1.2.x-dev`.
- Complete the public-type reference documentation and executable examples;
  clarify collection costs, ordering, key lifetime and caller-managed limits.
- `composer test-conformance` checks the rules of the Specification that apply
  to this package. The classes that are not `final` and the public links of the
  nodes are listed there until the next major release.
- The package declares KaririCode Specification 4.11.0 (`extra.kariricode.spec`), and its quality
  record is [QD-V4110-COMPLIANCE](docs/quality/QD-V4110-COMPLIANCE.md). CI runs the gates with
  KaririCode DevKit 1.15.0, pinned by version and SHA-256.

### Documentation

- The README, in English and Portuguese, now opens with what the library is
  for, its use cases and its feature families (Specification 4.11.0 §17.2,
  E-101).

## [2.0.1] — 2026-12-20

### Changed

- Clarify private security reporting and support boundaries (PR #27).
  Documentation only; no runtime changes.

## [2.0.0] — 2026-12-18

Conformance with KaririCode Specification 4.8.1: the structures move to the
project structure of §31, each failure has its own final class with a code
of block DS 5400–5499 (ADR-001), and an instruction lane keeps the work of
the structures (ADR-002). The structures behave as before, apart from the
failures below. The README's "Upgrading from 1.x" lists every change.

### Changed

- **Breaking:** only the roles of §31 stay at the top of `src/`: the
  structures move under `Core/` (`KaririCode\DataStructure\Collection\`
  becomes `KaririCode\DataStructure\Core\Collection\`, and so on), and
  `Node` moves to `Core\Collection\`. The tests mirror the new folders.
- **Breaking:** one final class per code (§8.4, E-073, E-074; ADR-001):
  `InvalidCapacityException` (5400), `InvalidKeyTypeException` (5401),
  `IndexOutOfRangeException` (5402), `ElementNotFoundException` (5403),
  `RootReplacementException` (5404) and `BrokenInvariantException` (5470),
  built by ten named constructors, one per rule, replace the bare SPL
  exceptions. Each keeps the SPL type of its 1.x failure where one fits,
  so a `catch` of `\OutOfRangeException`, `\InvalidArgumentException` or
  `\LogicException` keeps working; `DataStructureException` takes every
  failure.
- **Breaking:** a root node asked to replace itself fails as
  `RootReplacementException` (was `\RuntimeException`), and a `TreeMap` key
  that is not an array key as `InvalidKeyTypeException` (was `\TypeError`).
- **Breaking:** `ArrayList::get()` with a key that is neither an integer
  nor a string fails as `InvalidKeyTypeException`, as `set()` did; a value a
  `LinkedList` does not hold fails as `ElementNotFoundException`, apart
  from an index it does not reach.
- Messages no longer repeat a key, an index or a value (E-047); the index,
  the capacity and the type of a key are typed data.
- **Breaking:** requires PHP 8.4; requires kariricode/exception ^2.2.1.
- Tests carry `#[Test]` and no `test` prefix, named by behaviour (§19.8).
- `devkit.php` pins the toolchain at exact versions (§32).
- Declares KaririCode Specification 4.8.1; the toolchain is kcode 1.9.0.

### Added

- An instruction lane (§13.4, E-078; ADR-002): `data-structure-ops` runs
  the common operations of six structures over 256 keys, in the `opcache`
  and `jit` modes, through `composer perf-cachegrind`.
- `tests/Conformance/ExceptionShapeTest.php` and `TestNamesTest.php` keep
  the exceptions to §8.4 and the test names to §19.8 on every run;
  `tests/Unit/Exception/NamedConstructorsTest.php` checks the code, the
  family, the message and the data of every named constructor.

### Removed

- The scratch B-tree scripts and the ad-hoc iterator benchmark that sat in
  `tests/`: they were not tests, and the lane measures the structures now.

## [1.2.1] — 2026-12-16

Declares KaririCode Specification 4.6.0. Nothing in the public API is
added, removed or renamed.

### Changed

- `composer.json` declares KaririCode Specification 4.6.0
  (`extra.kariricode.spec`), and `docs/quality/QD-V460-COMPLIANCE.md`
  records the gates it asks for.
- Every public type carries one tier of Specification §32.3 (`@api` or
  `@internal`); the README gains the Compatibility and Limits sections.
- The PHP examples of the README run in CI (`kcode docs:examples:run`).
- CI runs KaririCode Devkit 1.8.0 with the Specification 4.6 gates
  (`spec:check`, `perf:audit`), installs kcode with a verified checksum
  and pins every action by commit SHA.
- The README follows the KaririCode layout, with one license line.
- `TreeMap`'s removal fix-up and `BinaryHeap`'s sifting are split into
  smaller private methods to meet the §13 complexity budgets; the
  behaviour is unchanged.
- `composer.json` declares ARFA 1.3 level 1 and ASVS 5.0 level 1, and CI
  runs the complexity, mutation and security gates.
- `SECURITY.md` sits at the repository root.

## [1.2.0] — 2026-11-27

Fixes found when the quality gate of KaririCode Devkit first ran on this
package: PER-CS, PHPStan level 9, Psalm and PHPUnit pass now.

### Fixed

- **`TreeMap` broke the red-black rules on removal.** Removing a node with
  two children compared the successor's colour with the wrong constant, so a
  black successor skipped the fix-up and a red one ran it; removing a black
  node other than the root with one red child left the child red; and a
  successor without a right child skipped the fix-up altogether. Lookups
  stayed correct, but paths lost their balance and operations degraded
  towards O(n). Removal now follows RB-DELETE (Cormen et al.) with null
  leaves.
- **`TreeMap` had two notions of key equality.** `put()` took keys of which
  neither orders before the other (1 and 1.0, 1 and "1") for the same key,
  while `get()`, `containsKey()` and `remove()` required `===`: after
  `put(1, …)`, `put(1.0, …)` updated the entry that `get(1.0)` could not
  find. Every operation now uses the ordering of `put()`.
- **A `CircularArrayQueue` (`ArrayQueue`, `ArrayDeque`) built with capacity
  0** failed on its first `enqueue()` with a division by zero. A capacity
  below 1 is refused when the queue is built, with
  `InvalidArgumentException`.
- `TreeMap::getItems()` converts a bool or a float key to an int as PHP
  does, without the deprecation PHP raises for a float, and throws a
  `TypeError` naming the type of a key that cannot be an array key.

### Changed

- The parameters of `ArrayList::get()`/`set()` and `LinkedList::get()`/`set()`
  are named `$index`, and that of `TreeSet::union()`, `intersection()` and
  `difference()` `$other`, as in the kariricode/contract interfaces: named
  arguments written against the interfaces failed with an unknown-parameter
  error. Code that passed `key:` or `otherSet:` to these classes must use
  the new names.
- The methods that implement the contract carry `#[\Override]`, and the
  docblocks give the element types of arrays and iterators.
- The lock holds kariricode/contract 2.12.1; the requirement stays `^2.0`.
- CI pins its actions by commit SHA and kcode 1.2.2 by SHA-256.

### Added

- Tests: the red-black rules after 4,000 random insertions and removals,
  checked against a plain array, and a regression test for each fix above.

[Unreleased]: https://github.com/KaririCode-PHP/data-structure/compare/v2.1.0...HEAD
[2.1.0]: https://github.com/KaririCode-PHP/data-structure/compare/v2.0.1...v2.1.0
[2.0.1]: https://github.com/KaririCode-PHP/data-structure/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/KaririCode-PHP/data-structure/compare/v1.2.1...v2.0.0
[1.2.1]: https://github.com/KaririCode-PHP/data-structure/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/KaririCode-PHP/data-structure/releases/tag/v1.2.0
