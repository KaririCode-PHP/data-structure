# KaririCode Data Structure

[![CI](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/data-structure)](https://packagist.org/packages/kariricode/data-structure)
[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![ARFA](https://img.shields.io/badge/ARFA-1.3%20level%201-blue)](#conformance)
[![ASVS](https://img.shields.io/badge/ASVS-5.0%20level%201-blue)](SECURITY.md)
[![Spec](https://img.shields.io/badge/Spec-4.8.1-blue)](https://github.com/KaririCode-PHP/specification/releases/tag/v4.8.1)

Typed lists, stacks, queues, maps, sets and heaps for PHP: ArrayList, LinkedList, BinaryHeap, HashMap, TreeMap and more.

The **KaririCode Data Structure** component provides a collection of advanced data structures implemented in PHP, designed with strong typing and object-oriented principles. It includes implementations for various common structures like dynamic arrays, linked lists, heaps, queues, maps, sets, and stacks.

[Português](README.pt-br.md)

## Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Limits](#limits)
- [Errors](#errors)
- [Upgrading from 1.x](#upgrading-from-1x)
- [Conformance](#conformance)
- [Compatibility](#compatibility)
- [Development](#development)
- [Documentation](#documentation)
- [Security](#security)
- [Contributing](#contributing)
- [Changelog](#changelog)
- [License](#license)

## Features

- **ArrayList**: A dynamic array providing fast access and amortized O(1) complexity for adding elements.
- **LinkedList**: A doubly linked list with O(1) append, and O(n) for arbitrary index access and removal by value.
- **BinaryHeap**: A binary heap (min-heap or max-heap) with O(log n) insertion and polling; removal by value first searches the heap in O(n) time.
- **HashMap**: A hash-based map providing average O(1) complexity for put, get, and remove operations.
- **TreeMap**: A self-balancing red-black tree map with O(log n) time complexity for put, get, and remove operations.
- **TreeSet**: A set implementation backed by `TreeMap`, ensuring elements are stored in a sorted order.
- **ArrayDeque**: A double-ended queue using a circular array with amortized O(1) operations at both ends.
- **ArrayStack**: A stack implemented using a dynamic array, providing O(1) complexity for push, pop, and peek operations.

## Requirements

- PHP ^8.4
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.0
- [kariricode/exception](https://github.com/KaririCode-PHP/exception) ^2.2.1

## Installation

To install the **KaririCode DataStructure** component, use the following command:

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

### BinaryHeap Example

```php
use KaririCode\DataStructure\Core\Heap\BinaryHeap;

$heap = new BinaryHeap();
$heap->add(10);
$heap->add(5);
$heap->add(20);
assert($heap->poll() === 5); // min-heap by default
```

### HashMap Example

```php
use KaririCode\DataStructure\Core\Map\HashMap;

$map = new HashMap();
$map->put("key1", "value1");
assert($map->get("key1") === "value1");
```

### TreeSet Example

```php
use KaririCode\DataStructure\Core\Set\TreeSet;

$set = new TreeSet();
$set->add("value1");
$set->add("value2");
assert($set->contains("value1"));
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
- `TreeMap`, `TreeSet` and `BinaryHeap` use PHP's comparison for ordinary values; a heap also accepts objects implementing `Comparable`. Use a consistent ordering and do not mix incompatible key domains.
- `HashMap` normalizes scalar keys as PHP array keys and uses object hashes for object keys; do not mix key domains or retain object-key entries beyond the key objects' lifetime.
- `ArrayList` keys are ints or strings; any other key type is refused at runtime.
- `BinaryHeap::insert()` at an index exists for the `Collection` contract and re-heapifies after it: the heap order, not the index, decides where the element ends up.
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
| 5470 | `BrokenInvariantException` | `\LogicException` | one per red-black invariant of `TreeMap` |

A message never repeats a key, an index or a value (E-047): the index, the
capacity and the type of a key are typed data (`$index`, `$capacity`,
`$type`).

## Upgrading from 1.x

- The structures move under `Core/` (Spec §31): `KaririCode\DataStructure\Collection\` becomes `KaririCode\DataStructure\Core\Collection\`, and so on for `Heap`, `Map`, `Queue`, `Set`, `Stack` and `Tree`; `KaririCode\DataStructure\Node` becomes `KaririCode\DataStructure\Core\Collection\Node`.
- The failures above replace bare SPL exceptions. A `catch` of `\OutOfRangeException` or `\InvalidArgumentException` keeps working; a `catch (\RuntimeException)` around `replaceWith()` catches `RootReplacementException` instead, and a `catch (\TypeError)` around a `TreeMap` key catches `InvalidKeyTypeException`.
- `ArrayList::get()` with a key that is neither an integer nor a string throws `InvalidKeyTypeException` (5401), as `set()` already refused it; 1.x reported it as out of range.
- `LinkedList::get()` and `set()` with a value the list does not hold throw `ElementNotFoundException` (5403); with an index it does not reach, `IndexOutOfRangeException` (5402).
- Requires PHP 8.4.

## Conformance

This revision declares KaririCode Specification 4.8.1, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). The historical [QD-V480-COMPLIANCE](docs/quality/QD-V480-COMPLIANCE.md) records measurements of version 2.0.0 on the identified CI revision. It is not a fresh admission result for a subsequent revision. The [2.0.2 candidate quality record](docs/quality/QD-V4103-COMPLIANCE.md) identifies the current scope and evidence separately. The ASVS requirements are mapped in [SECURITY.md](SECURITY.md).

## Compatibility

The 20 public types tagged `@api` are covered: within 2.x, a release does not remove or rename a type, a public method, a public property, a constant or an enum case, and does not change a signature in a way that breaks a caller (KaririCode Specification §32.3). The 1 type tagged `@internal` is implementation: other packages do not use it, and it may change in any release. Message texts, performance and cache or serialized formats are not part of the promise.

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer, Infection and the complexity rules, at the versions `devkit.php` pins, into `.kcode/` (git-ignored) the first time a command needs them.

Install `kcode` 1.14.0 once (PHP 8.4+), checking its SHA-256:

```bash
curl -fsSLo kcode.phar https://github.com/KaririCode-PHP/devkit/releases/download/v1.14.0/kcode.phar
curl -fsSLo kcode.phar.sha256 https://github.com/KaririCode-PHP/devkit/releases/download/v1.14.0/kcode.phar.sha256
sha256sum -c kcode.phar.sha256 && sudo install -m 0755 kcode.phar /usr/local/bin/kcode
```

From the repository root:

```bash
composer install          # runtime dependencies only
kcode init                # the toolchain pinned in devkit.php, into .kcode/
composer check            # style, PHPStan, Psalm, complexity, the suites, mutation
composer security         # validate, audit of both locks, secret scan
composer perf-cachegrind  # the data-structure-ops lane against its baseline (Valgrind; ADR-002)
```

Project overrides go in `devkit.php` (`kcode init --config` writes a template); run `kcode init` after editing it. `kcode clean --all` removes `.kcode/`.

## Documentation

- [ADRs](docs/adr/): the decisions behind 2.0.0, one class per failure and the structures lane.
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
