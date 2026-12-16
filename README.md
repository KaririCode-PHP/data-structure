# KaririCode Data Structure

[![CI](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/data-structure)](https://packagist.org/packages/kariricode/data-structure)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Typed lists, stacks, queues, maps, sets and heaps for PHP: ArrayList, LinkedList, BinaryHeap, HashMap, TreeMap and more.

The **KaririCode Data Structure** component provides a collection of advanced data structures implemented in PHP, designed with strong typing and object-oriented principles. It includes implementations for various common structures like dynamic arrays, linked lists, heaps, queues, maps, sets, and stacks.

[Português](README.pt-br.md)

## Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Limits](#limits)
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
- **LinkedList**: A doubly linked list with O(1) insertion and removal at both ends, and O(n) for arbitrary index access.
- **BinaryHeap**: A binary heap (min-heap or max-heap) with O(log n) for insertions, removals, and polling.
- **HashMap**: A hash-based map providing average O(1) complexity for put, get, and remove operations.
- **TreeMap**: A self-balancing red-black tree map with O(log n) time complexity for put, get, and remove operations.
- **TreeSet**: A set implementation backed by `TreeMap`, ensuring elements are stored in a sorted order.
- **ArrayDeque**: A double-ended queue using a circular array with amortized O(1) operations at both ends.
- **ArrayStack**: A stack implemented using a dynamic array, providing O(1) complexity for push, pop, and peek operations.

## Requirements

- PHP ^8.3
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.0

## Installation

To install the **KaririCode DataStructure** component, use the following command:

```bash
composer require kariricode/data-structure
```

## Usage

### ArrayList Example

```php
use KaririCode\DataStructure\Collection\ArrayList;

$list = new ArrayList();
$list->add("Item 1");
$list->add("Item 2");
echo $list->get(0); // Outputs: Item 1
```

### LinkedList Example

```php
use KaririCode\DataStructure\Collection\LinkedList;

$linkedList = new LinkedList();
$linkedList->add("First");
$linkedList->add("Second");
$linkedList->remove("First");
```

### BinaryHeap Example

```php
use KaririCode\DataStructure\Heap\BinaryHeap;

$heap = new BinaryHeap();
$heap->add(10);
$heap->add(5);
$heap->add(20);
echo $heap->poll(); // Outputs: 5 (min-heap by default)
```

### HashMap Example

```php
use KaririCode\DataStructure\Map\HashMap;

$map = new HashMap();
$map->put("key1", "value1");
echo $map->get("key1"); // Outputs: value1
```

### TreeSet Example

```php
use KaririCode\DataStructure\Set\TreeSet;

$set = new TreeSet();
$set->add("value1");
$set->add("value2");
echo $set->contains("value1"); // Outputs: true
```

### ArrayStack Example

```php
use KaririCode\DataStructure\Stack\ArrayStack;

$stack = new ArrayStack();
$stack->push("First");
$stack->push("Second");
echo $stack->peek(); // Outputs: Second
$stack->pop();       // Removes "Second"
```

### ArrayDeque Example

```php
use KaririCode\DataStructure\Queue\ArrayDeque;

$deque = new ArrayDeque();
$deque->addFirst("First");
$deque->addLast("Last");
echo $deque->peekLast(); // Outputs: Last
$deque->removeLast();    // Removes "Last"
```

## Limits

- No collection caps its size: one filled from untrusted input can exhaust memory ([SECURITY.md](SECURITY.md)).
- `TreeMap`, `TreeSet` and `BinaryHeap` order keys with PHP's comparison: keys of mixed types compare as PHP compares them.
- `ArrayList` keys are ints or strings; any other key type is refused at runtime.
- `BinaryHeap::insert()` at an index exists for the `Collection` contract and re-heapifies after it: the heap order, not the index, decides where the element ends up.
- The collections hold `mixed`: they carry no generic types for static analysis.

## Conformance

This revision declares KaririCode Specification 4.6.0, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). Its quality record, measured on the CI run of the revision, is [QD-V460-COMPLIANCE](docs/quality/QD-V460-COMPLIANCE.md).

## Compatibility

The 12 public types tagged `@api` are covered: within 1.x, a release does not remove or rename a type, a public method, a public property, a constant or an enum case, and does not change a signature in a way that breaks a caller (KaririCode Specification 4.6 §32.3). The 1 type tagged `@internal` is implementation: other packages do not use it, and it may change in any release. Message texts, performance and cache or serialized formats are not part of the promise.

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer and Rector into `.kcode/` (git-ignored) the first time a command needs them.

Install `kcode` once (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

From the repository root:

```bash
composer install          # runtime dependencies only
kcode init                # generate .kcode/ and install the toolchain (first run)
kcode test                # PHPUnit (--coverage, --suite=Unit, any PHPUnit option)
kcode analyse             # PHPStan, then Psalm
kcode cs:fix              # apply the code style (--check reports only)
kcode quality             # the CI gate: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # the same gate inside the kcode PHP container
```

Project overrides go in `devkit.php` (`kcode init --config` writes a template); run `kcode init` after editing it. `kcode clean --all` removes `.kcode/`.

## Documentation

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
