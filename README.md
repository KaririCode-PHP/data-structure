# KaririCode Data Structure

[![CI](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/data-structure)](https://packagist.org/packages/kariricode/data-structure)
[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![ARFA](https://img.shields.io/badge/ARFA-1.3%20level%201-blue)](#conformance)
[![ASVS](https://img.shields.io/badge/ASVS-5.0%20level%201-blue)](SECURITY.md)
[![Spec](https://img.shields.io/badge/Spec-4.12.0-blue)](https://github.com/KaririCode-PHP/specification/releases/tag/v4.12.0)

Lists, stacks, queues, maps, sets and heaps for PHP: ArrayList, LinkedList, BinaryHeap, HashMap, TreeMap and more.

A PHP array can play a list, a queue, a map and a set, but the code that uses it
does not say which one it is, and it leaves the order, the priority and the empty
case to each caller. This library gives each need its own class, with the
operations that belong to it.

Use it to run the most urgent task first, process work in arrival order, keep
results sorted by key while they arrive, or compare two sets of permissions. The
structures live in the memory of one PHP process: no framework, no extension and
no running service.

[Português](README.pt-br.md)

## Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Limits](#limits)
- [Errors](#errors)
- [From getItems() to items()](#from-getitems-to-items)
- [Upgrading from 1.x](#upgrading-from-1x)
- [Conformance](#conformance)
- [Compatibility](#compatibility)
- [Development](#development)
- [Documentation](#documentation)
- [Security](#security)
- [Contributing](#contributing)
- [Changelog](#changelog)
- [License](#license)

## Overview

Choose the structure by the way you take the values out: in the order they came,
last in first out, by priority, by key or in sorted order. Each class keeps that
order on every write and implements an interface of kariricode/contract, so your
code can ask for a `Queue` or a `Map` and not for one implementation.

| You want to … | Use | See |
|---|---|---|
| Keep a batch in insertion order and read it by position | `ArrayList` | [Example](#arraylist-preserve-order-in-an-in-memory-batch) |
| Handle work in arrival order | `ArrayQueue` | [Example](#arrayqueue-example) |
| Add and take work at both ends, as in a sliding window | `ArrayDeque` | [Example](#arraydeque-example) |
| Undo the last step, or walk a tree depth first | `ArrayStack` | [Example](#arraystack-example) |
| Take the most urgent task, or the smallest or largest value, next | `BinaryHeap` | [Example](#binaryheap-example) |
| Look a value up by its key | `HashMap` | [Example](#hashmap-example) |
| Keep a report or a schedule sorted by key while it fills | `TreeMap` | [Example](#treemap-example) |
| Keep unique, sorted values and compare two groups of them | `TreeSet` | [Example](#treeset-example) |

The library holds values and nothing else. The application limits how many it
stores and validates them, and writes them to a file or a database when they must
outlive the process. For jobs that other processes run, use kariricode/queue; for
values that expire, kariricode/cache.

## Features

| Family | Class | Order | Cost of the main operations |
|---|---|---|---|
| Lists | [`ArrayList`](#arraylist-preserve-order-in-an-in-memory-batch) | insertion | append amortized O(1), read and replace by index O(1), find or remove by value O(n) |
| Lists | [`LinkedList`](#linkedlist-example) | insertion | append O(1); read by index, find and remove by value O(n), without moving the other values |
| Queues | [`ArrayQueue`](#arrayqueue-example) | first in, first out | add and take amortized O(1) |
| Queues | [`ArrayDeque`](#arraydeque-example) | both ends | add and take at either end amortized O(1) |
| Stack | [`ArrayStack`](#arraystack-example) | last in, first out | push, pop and peek O(1) |
| Heap | [`BinaryHeap`](#binaryheap-example) | smallest first (`'min'`, the default) or largest first (`'max'`) | add and take O(log n), peek O(1), remove by value O(n) |
| Maps | [`HashMap`](#hashmap-example) | insertion | write, read and remove O(1) on average |
| Maps | [`TreeMap`](#treemap-example) | sorted by key (red-black tree) | write, read and remove O(log n) |
| Set | [`TreeSet`](#treeset-example) | sorted, no repeated value | add, find and remove O(log n) |

- **Your own priority** — a heap compares plain values as PHP does, or calls
  `compareTo()` when the values implement kariricode/contract's `Comparable`.
- **Set operations** — union, intersection and difference return a new set and
  leave both operands as they were.
- **Reading it all** — the maps and the set work in `foreach`; the lists, queues,
  stack, `TreeMap` and `TreeSet` give their values as an array with `items()`.
- **Queues that grow** — a queue or a deque takes an initial capacity (16 unless
  set) and doubles it when it is full.
- **Nodes** — `LinkedList::find()` returns the list's node with its neighbours,
  and the package exposes a plain tree node (`TreeNode`) and a red-black one
  (`TreeMapNode`) for a tree of your own. Read them; changing the links of a node
  that a list still owns breaks the list.
- **Typed failures** — an unavailable index, a key of a wrong type or a bad
  capacity throws its own exception class with a code ([Errors](#errors)).

## Requirements

- PHP ^8.4
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.0 || ^3.0
- [kariricode/exception](https://github.com/KaririCode-PHP/exception) ^3.0

## Installation

```bash
composer require kariricode/data-structure
```

## Usage

### ArrayList: preserve order in an in-memory batch

After installing the package, save the entire example as `batch.php` in the Composer project root. Run `php -d zend.assertions=1 -d assert.exception=1 batch.php`. It stores two order identifiers in insertion order; no database or other service is involved.

```php
<?php

declare(strict_types=1);

use KaririCode\DataStructure\Core\Collection\ArrayList;

require_once 'vendor/autoload.php';

$orders = new ArrayList();
$orders->add('order-42');
$orders->add('order-43');
assert($orders->get(0) === 'order-42');
assert($orders->get(1) === 'order-43');
echo $orders->get(0) . PHP_EOL;
```

The expected output is `order-42`. The remaining examples use the same Composer autoloader; each demonstrates a different access pattern.

### LinkedList Example

```php
use KaririCode\DataStructure\Core\Collection\LinkedList;

$linkedList = new LinkedList();
$linkedList->add("First");
$linkedList->add("Second");
$linkedList->remove("First");
assert($linkedList->get(0) === "Second");
```

### ArrayQueue Example

```php
use KaririCode\DataStructure\Core\Queue\ArrayQueue;

$queue = new ArrayQueue();
$queue->enqueue("welcome e-mail");
$queue->enqueue("invoice");
assert($queue->dequeue() === "welcome e-mail");
assert($queue->peek() === "invoice");
```

### BinaryHeap Example

```php
use KaririCode\DataStructure\Core\Heap\BinaryHeap;

$heap = new BinaryHeap();
$heap->add(10);
$heap->add(5);
$heap->add(20);
assert($heap->poll() === 5); // min-heap by default
```

Values that implement `Comparable` decide their own priority:

```php
use KaririCode\Contract\DataStructure\Behavioral\Comparable;
use KaririCode\DataStructure\Core\Heap\BinaryHeap;

final readonly class Task implements Comparable
{
    public function __construct(public string $name, public int $urgency) {}

    public function compareTo(mixed $other): int
    {
        return $other instanceof self ? $this->urgency <=> $other->urgency : 1;
    }
}

$tasks = new BinaryHeap('max');
$tasks->add(new Task('send the newsletter', 1));
$tasks->add(new Task('capture the payment', 9));
$next = $tasks->poll();
assert($next instanceof Task && $next->name === 'capture the payment');
```

### HashMap Example

```php
use KaririCode\DataStructure\Core\Map\HashMap;

$map = new HashMap();
$map->put("key1", "value1");
assert($map->get("key1") === "value1");
```

### TreeMap Example

```php
use KaririCode\DataStructure\Core\Map\TreeMap;

$revenue = new TreeMap();
$revenue->put("2026-03", 310);
$revenue->put("2026-01", 120);
assert($revenue->keys() === ["2026-01", "2026-03"]);
assert($revenue->get("2026-03") === 310);
```

### TreeSet Example

```php
use KaririCode\DataStructure\Core\Set\TreeSet;

$set = new TreeSet();
$set->add("value1");
$set->add("value2");
assert($set->contains("value1"));
```

Compare what a user has with what a task needs:

```php
use KaririCode\DataStructure\Core\Set\TreeSet;

$granted = new TreeSet();
$granted->add("read");
$needed = new TreeSet();
$needed->add("write");
$needed->add("read");
assert($needed->difference($granted)->items() === ["write"]);
```

### ArrayStack Example

```php
use KaririCode\DataStructure\Core\Stack\ArrayStack;

$stack = new ArrayStack();
$stack->push("First");
$stack->push("Second");
assert($stack->peek() === "Second");
assert($stack->pop() === "Second");
assert($stack->peek() === "First");
```

### ArrayDeque Example

```php
use KaririCode\DataStructure\Core\Queue\ArrayDeque;

$deque = new ArrayDeque();
$deque->addFirst("First");
$deque->addLast("Last");
assert($deque->peekLast() === "Last");
assert($deque->removeLast() === "Last");
assert($deque->peekLast() === "First");
```

## Limits

- No collection caps its size: one filled from untrusted input can exhaust memory ([SECURITY.md](SECURITY.md)).
- The structures live in one process and are not synchronized: nothing is saved, and nothing is shared between workers.
- An empty queue, stack or heap and an absent map key give `null`. When you store `null` yourself, ask `isEmpty()` or `containsKey()` first.
- `TreeMap` and `TreeSet` compare numeric strings as numbers, as PHP does: `"1"` and `"01"` are one key. Do not use them to keep such codes apart.
- `TreeMap::items()` and `foreach` turn keys into PHP array keys: `1.2` and `1.7` become one entry. `keys()` and `values()` give every entry.
- `TreeMap`, `TreeSet` and `BinaryHeap` use PHP's comparison for ordinary values; a heap also accepts objects implementing `Comparable`. Use a consistent ordering and do not mix incompatible key domains.
- `HashMap` normalizes scalar keys as PHP array keys: `1`, `true`, `"1"` and `1.9` are one key. An object key is stored as its `spl_object_hash()`, and `keys()` gives that hash, not the object. The map keeps the object in memory until you remove its entry or clear the map. Object keys belong to a live map; native serialization is unsupported. Persist explicit scalar identifier/value records instead ([ADR-004](docs/adr/ADR-004-object-key-serialization.md)).
- `ArrayList` keys are ints or strings; any other key type is refused at runtime.
- `BinaryHeap::insert()` exists for the `Heap` contract: it adds the element, and the heap order, not the index, decides where it ends up. `add()` does the same without an index.
- Only `'min'` and `'max'` are accepted; an unsupported type raises `InvalidHeapTypeException`. If a comparison throws during addition, insertion, polling or removal, the heap-owned structure is unchanged. Comparator side effects and reentrant mutations are not rolled back.
- `TreeMap` and `TreeSet` treat objects that PHP cannot order, such as instances of two classes, as one key: the set keeps the first and the map replaces its value.
- Values of equal priority leave a `BinaryHeap` in no fixed order, not in the order they arrived.
- The collections hold `mixed`: they carry no generic types for static analysis.

## Errors

Each failure is a final class built only by its named constructors, one per
rule, with a code of block DS 5400–5499 and a message that starts with
`[DS_54xx]` (ADR-001). All are kariricode/contract `Configuration`
failures: a call the calling code got wrong, or a defect of the package;
none is a request's caller's to fix. `DataStructureException` takes every
failure, and `$errorCode` is a `DsCode`.

| Code | Class | Extends | Named constructors |
|---|---|---|---|
| 5400 | `InvalidCapacityException` | `\InvalidArgumentException` | `belowOne(int $capacity)` |
| 5401 | `InvalidKeyTypeException` | `\InvalidArgumentException` | `notIntOrString(string $type)`, `notScalarOrObject(string $type)` |
| 5402 | `IndexOutOfRangeException` | `\OutOfRangeException` | `noElementAt(int\|string $index)` |
| 5403 | `ElementNotFoundException` | `\OutOfRangeException` | `noEqualElement()` |
| 5404 | `RootReplacementException` | `\InvalidArgumentException` | `withoutParent()` |
| 5405 | `InvalidHeapTypeException` | `\InvalidArgumentException` | `unsupported()` |
| 5470 | `BrokenInvariantException` | `\LogicException` | one per red-black invariant of `TreeMap` |

A message never repeats a key, an index or a value (E-047): the index, the
capacity and the type of a key are typed data (`$index`, `$capacity`,
`$type`).

## From getItems() to items()

Since 2.2.0, `ArrayList`, `LinkedList`, `ArrayStack`, `ArrayQueue`, `ArrayDeque`, `TreeMap` and `TreeSet` give their elements with `items()`, the name that kariricode/contract 3.0 uses. `getItems()` is deprecated: it gives the same array, raises no notice and stays until 3.0.0 of this package removes it.

- **You call `getItems()`:** call `items()`. PHPStan with `phpstan/phpstan-deprecation-rules`, and Psalm, report the calls that are left.
- **Your code receives the `Collection` interface:** on Contract 2.x the interface declares only `getItems()`, so keep that call until you move to Contract 3.0, or ask for the concrete class.
- **You extend a structure and override `getItems()`:** override `items()` instead. `getItems()` calls it, and so does the `foreach` of a `TreeMap`.
- **Your subclass already has a method named `items()`:** it has to be public and not static, declare the return type `array` and take no required argument, or PHP refuses to load the class. It also has to give every element, because `getItems()`, `addAll()` and the `foreach` of a `TreeMap` now read it, and to get them from `parent::items()`. One that calls `getItems()`, which worked in 2.1.0, calls itself until PHP stops with a fatal error.

This package accepts Contract 2.x and 3.0. With Contract 3.0, Composer installs kariricode/exception 3.1 or later, the first release that accepts it. If your own code implements or calls the interfaces of Contract, require the major version you need in your `composer.json`.

## Upgrading from 1.x

- The structures move under `Core/` (Spec §31): `KaririCode\DataStructure\Collection\` becomes `KaririCode\DataStructure\Core\Collection\`, and so on for `Heap`, `Map`, `Queue`, `Set`, `Stack` and `Tree`; `KaririCode\DataStructure\Node` becomes `KaririCode\DataStructure\Core\Collection\Node`.
- The failures above replace bare SPL exceptions. A `catch` of `\OutOfRangeException` or `\InvalidArgumentException` keeps working; a `catch (\RuntimeException)` around `replaceWith()` catches `RootReplacementException` instead, and a `catch (\TypeError)` around a `TreeMap` key catches `InvalidKeyTypeException`.
- `ArrayList::get()` with a key that is neither an integer nor a string throws `InvalidKeyTypeException` (5401), as `set()` already refused it; 1.x reported it as out of range.
- `LinkedList::get()` and `set()` with a value the list does not hold throw `ElementNotFoundException` (5403); with an index it does not reach, `IndexOutOfRangeException` (5402).
- Requires PHP 8.4.

## Conformance

This revision declares KaririCode Specification 4.12.0, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). Its quality record is [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

The ASVS requirements are mapped in [SECURITY.md](SECURITY.md); the records of earlier versions are in [docs/quality](docs/quality).

## Compatibility

The 21 public types tagged `@api` are covered: within 2.x, a release does not remove or rename a type, a public method, a public property, a constant or an enum case, and does not change a signature in a way that breaks a caller (KaririCode Specification §32.3). The 1 type tagged `@internal` is implementation: other packages do not use it, and it may change in any release. Message texts, performance and cache or serialized formats are not part of the promise.

2.1.0 makes three exceptions, to correct wrong results:

- `HashMap` keeps a key object in memory until you remove its entry or clear the map, and `serialize()` writes the key objects too. It fails, with the exception of PHP itself, when one of them cannot be serialized, such as a closure or an object that holds one. 2.0.1 kept only the hash of a key object: `serialize()` never failed because of one, but a new object could find the entry of a key that was freed. For a map that you serialize, use integers or strings as keys ([Limits](#limits)).
- A clone of a `TreeMap` or a `TreeSet` has its own entries. In 2.0.1 a write to one of the two also changed the other. Where two parts of your code should see the same entries, give both the same object. A subclass that declares `__clone()` has to make it public, or PHP refuses to load the class, and has to call `parent::__clone()`.
- `BinaryHeap::insert()` adds the element, and the heap grows by one. In 2.0.1 the element replaced the one at that index. To replace an element, `remove()` it and `add()` the new one.

They did not wait for 3.0, because until then a map could give the value of another key, and a write to a clone or `insert()` could lose entries ([ADR-003](docs/adr/ADR-003-each-structure-keeps-its-own-entries.md)).

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer, Infection and the complexity rules, at the versions `devkit.php` pins, into `.kcode/` (git-ignored) the first time a command needs them.

Install once the `kcode` release that [`ci.yml`](.github/workflows/ci.yml) pins by version and SHA-256 (PHP 8.4+).

From the repository root:

```bash
composer install          # runtime dependencies only
kcode init                # the toolchain pinned in devkit.php, into .kcode/
composer check            # style, PHPStan, Psalm, complexity, the suites, mutation
composer test-conformance # the rules of the Specification, read from the code
composer security         # validate, audit of both locks, secret scan, fail-closed tests
composer perf-cachegrind  # the data-structure-ops lane against its baseline (Valgrind; ADR-002)
```

Project overrides go in `devkit.php` (`kcode init --config` writes a template); run `kcode init` after editing it. `kcode clean --all` removes `.kcode/`.

## Documentation

- [ADRs](docs/adr/): the decisions behind 2.0.0, one class per failure and the structures lane, and behind 2.1.0, each structure keeps its own entries.
- [QD-V4120-COMPLIANCE: kariricode/data-structure 2.2.0](docs/quality/QD-V4120-COMPLIANCE.md): the gates of this version.
- [QD-V4110-COMPLIANCE: kariricode/data-structure 2.1.0](docs/quality/QD-V4110-COMPLIANCE.md): the gates of 2.1.0.
- [QD-V4103-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V4103-COMPLIANCE.md): the gates of an earlier candidate of 2.1.0.
- [DevKit 1.14.0 baseline](docs/quality/DEVKIT-1140-BASELINE.md): the measurements taken when the cognitive complexity checks changed.
- [QD-V480-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V480-COMPLIANCE.md): the gates of Specification 4.8.1, measured in CI.
- [QD-V460-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V460-COMPLIANCE.md): the gates of Specification 4.6.0, measured in CI.

## Security

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/data-structure/security/advisories/new);
please do not open a public issue.

## Contributing

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/data-structure/issues); pull
requests must pass the CI gates.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
