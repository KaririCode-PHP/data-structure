# QD-V4120-COMPLIANCE: kariricode/data-structure

Quality record of version 2.2.0 against KaririCode Specification 4.12.0 (§29.4).
The gates ran on 2026-12-30 on revision [`e1da4cd09`](https://github.com/KaririCode-PHP/data-structure/commit/e1da4cd099620c8ecc81a3f00de22497169731db),
with PHP 8.4.29, the official KaririCode DevKit 1.15.0 (`kcode.phar`, SHA-256
`27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`) and the tools locked in `devkit.lock`.

- **Status: PASS** (G1, G4 and G5)

**Standards:** Specification 4.12.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

G6, the security gate of §24, is decided from the receipt of the exact commit of the release (§24.7), so its
result cannot be in this file: the GitHub release publishes the receipt and the SHA-256 of its `SHA256SUMS`.

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Static analysis | `composer phpstan` | level max, no error, no baseline | no error | pass |
| Code style | `composer cs-check` | no file to fix (`@PER-CS3x0`) | 0 of 38 files | pass |
| Complexity | `composer complexity` | budgets of §13, cognitive complexity included | 159 methods within the budgets, 2 accepted | pass |
| Algorithmic cost | `composer perf-audit` | no finding outside the baseline (§13.3) | 21 files, 0 findings, 0 accepted | pass |
| Instruction counts | `composer perf-cachegrind` | each lane within 1% of its baseline (§13.4) | data-structure-ops: 12,578,128 opcache (-4.08%), 11,277,010 jit (-14.25%) instructions per steady pass | pass |
| Unit tests | `composer test` | every suite passes; no failure, warning, deprecation or risky test | 259 tests, 1,656,932 assertions | pass |
| Coverage | `kcode test --coverage` | §19.5: 90% of the domain, 80% overall | lines: 98.03% (547 of 558), domain 98.12% (522 of 532); branches: 96.29% (493 of 512), domain 96.36% (476 of 494) (a lower bound: 1 property test with thousands of iterations left out of the branch count) | pass |
| Mutation | `composer mutation` | MSI and covered-code MSI at least 80% (§19.4) | covered-code MSI 86%, 578 mutants, 77 not detected | pass |
| Conformance | `composer test-conformance` | the rules of §29.2 pass | 28 tests, 629 assertions, part of the suite above | pass |
| Type coverage | `composer psalm` | error level 1, no error, no baseline | no error | pass |
| Security | `composer security` | no advisory, no secret, the fail-closed suite passes (§24) | no advisory in the project and toolchain locks, 0 secrets, 12 fail-closed tests | pass |
| Specification | `kcode spec:check` | nothing failed | 7 checks passed, 1 warning: DevKit 1.15.0 checks against 4.11.0, and neither 4.11.1 nor 4.12.0 changed a check | pass |
| Examples (§17.3) | `kcode docs:examples:run` | every example that is not illustrative runs | 43 run, 0 illustrative | pass |

Complexity accepts 2 legacy breaches (§13.2), listed in `tools/complexity-baseline.json`:

- `TreeMapNode::__construct` (parameters): A red-black tree node of the public API (@api): key, value, colour and the three links are promoted public properties, and TreeMap reads and rewires them directly. A parameter object would change the constructor every caller uses (§32.3).
- `TreeNode::__construct` (parameters): A binary tree node of the public API (@api): key, value and the three links are promoted public properties, the shape every tree in the package builds on. A parameter object would change the constructor every caller uses (§32.3).

2.2.0 adds these overrides of the analysers (§29.1, E-077). Each has its reason beside it:

- `ArrayList` and `LinkedList` read another collection through the name that the installed Contract declares. An
  analyser reads only that Contract, so each file has one `assert()` and one `@var` there. The same lines use
  `get_class_methods()`, because with Contract 3.0 PHPStan reports `method_exists()` as always true.
- `psalm.xml` does not ask for `#[\Override]` in these two files, because PHP refuses the attribute on the name that
  the installed Contract does not declare. A conformance test lists the two methods and fails for any other.

## Both major versions of Contract

2.2.0 accepts kariricode/contract `^2.0 || ^3.0`.

| Contract | What ran, with PHP 8.4.29 | Result |
|---|---|---|
| 2.17.4, the version in `composer.lock` | every check above, in the CI run below | pass |
| 2.14.1, the lowest version that kariricode/exception accepts | the tests, PHPStan, Psalm, style and complexity, on a clean clone | 259 tests pass, no error |
| 2.18.0 | the same, on a clean clone | 259 tests pass, no error |
| 3.0.0 before its release, commit [`880f388`](https://github.com/KaririCode-PHP/contract/commit/880f388da6e816ede32deeb128f9848c09eddb14) | the same, on a clean clone | 259 tests pass, no error |

CI runs only the first row. Ten of the 77 undetected mutants are in the lines that choose the name for Contract 3.0,
which CI does not install. Each of the ten fails the tests when Contract 3.0.0 is installed: the same mutation run
then gives 88%, with 67 not detected.

With Contract 3.0, Composer has to choose kariricode/exception 3.1.0 or later. A
new project that requires `^2.2` was resolved both ways: with exception 3.1.0 it receives Contract 3.0.0, and with
exception 3.0.1 it receives Contract 2.18.0.

## Reproduction

[CI run 52776254953](https://github.com/KaririCode-PHP/data-structure/actions/runs/52776254953) ran every check above except coverage and the instruction counts,
which CI does not repeat. Coverage ran on the same revision: lines with PCOV and PHP 8.4.29, and branches with Xdebug and
PHP 8.4.27, in a container without network (PHPUnit with `--path-coverage`).
The instruction counts ran in a container without network, with Valgrind 3.24.0 and PHP 8.4.28, the build of the baseline.

## Not automated

An independent reviewer decided these gates on 2026-12-30, on revision
`e1da4cd099620c8ecc81a3f00de22497169731db`. The reviewer is an AI agent (Claude) that wrote
none of the changes, except the text of one correction. It first refused G2, on `5c2ec3cb3`, because the upgrade note
left out a case in which a subclass stops with a fatal error. The changelog and both READMEs now have its words. It
also found that `addAll()` could read the wrong method of a collection with Contract 3.0. The code was corrected, with
a test, before this decision.

| Gate | Decision | What it rests on |
|---|---|---|
| G2, the content: C1–C5 of §17.1, the README rules of §17.2, and whether each document serves its kind (§17.6) | Accepted | The upgrade note in the changelog and in both READMEs names the case that ends in a fatal error and the way out. The reviewer followed it with both major versions of Contract, and `parent::items()` works for the lists, the map and the set. It ran each claim of ADR-003 and of the README's three exceptions on 2.0.1, 2.1.0 and this revision, and all are true. |
| G3: a manual review for P0 issues | Accepted, no P0 | The reviewer tried to break `addAll()`, `items()` and `getItems()` in 62 cases with Contract 2.14.1, 2.17.4, 2.18.0 and 3.0.0, and each gave the expected result. The 259 tests, PHPStan, Psalm, style and complexity pass with the same four versions, without a cached result of PHPStan. By Reflection, the public API only gains `items()`, and serialized data of 2.1.0 can be read. |
| G4: the declared levels have evidence | Accepted | ARFA 1.3 level 1 and ASVS 5.0 level 1 agree in `composer.json` and both READMEs, and SECURITY.md gives the same ASVS level. The tests that SECURITY.md names exist, and the 12 fail-closed tests pass. |

The commits after that revision change only this record.

The reviewer measured the coverage and the instruction counts again. It read the mutation result in the CI run and
did not repeat it. On PHP 8.5.14 the 259 tests pass too, but nine calls in the tests raise a deprecation, so PHPUnit
ends with exit code 1.
