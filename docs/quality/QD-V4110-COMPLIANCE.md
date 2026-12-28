# QD-V4110-COMPLIANCE: kariricode/data-structure

Quality record of version 2.1.0 against KaririCode Specification 4.11.0 (§29.4).
The gates ran on 2026-12-28 on revision [`f94f6675c`](https://github.com/KaririCode-PHP/data-structure/commit/f94f6675c33798bdf1fae4bf604d078af3a56ddc),
with PHP 8.4.29, the official KaririCode DevKit 1.15.0 (`kcode.phar`, SHA-256
`27d68088e0d467b7c1f2a3349dab10608198415d88ef086192c7b56169a1bc9a`) and the tools locked in `devkit.lock`.
The commits after it add these results and corrections of documents, and change nothing else.

- **Status: PASS** (G1, G4 and G5)

**Standards:** Specification 4.11.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

G6, the security gate of §24, runs on the exact commit of the release, so its result cannot be
in this file: the GitHub release carries its evidence.

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Static analysis | `composer phpstan` | level max, no error, no baseline | no error | pass |
| Code style | `composer cs-check` | no file to fix (`@PER-CS3x0`) | 0 of 36 files | pass |
| Complexity | `composer complexity` | budgets of §13, cognitive complexity included | 151 methods within the budgets, 2 accepted | pass |
| Algorithmic cost | `composer perf-audit` | no finding outside the baseline (§13.3) | 21 files, 0 findings, 0 accepted | pass |
| Instruction counts | `composer perf-cachegrind` | each lane within 1% of its baseline (§13.4) | data-structure-ops: 12,578,103 opcache (-4.08%), 12,269,320 jit (-6.70%) instructions per steady pass | pass |
| Unit tests | `composer test` | every suite passes; no failure, warning, deprecation or risky test | 245 tests, 1,656,887 assertions | pass |
| Coverage | `kcode test --coverage` | §19.5: 90% of the domain, 80% overall | lines: 97.97% (531 of 542), domain 98.06% (506 of 516); branches: 96.94% (475 of 490), domain 97.03% (458 of 472) (a lower bound: 1 property test with thousands of iterations left out of the branch count) | pass |
| Mutation | `composer mutation` | MSI and covered-code MSI at least 80% (§19.4) | covered-code MSI 87%, 550 mutants, 67 not detected | pass |
| Conformance | `composer test-conformance` | the rules of §29.2 pass | 27 tests, 604 assertions, part of the suite above | pass |
| Type coverage | `composer psalm` | error level 1, no error, no baseline | no error | pass |
| Security | `composer security` | no advisory, no secret, the fail-closed suite passes (§24) | no advisory in the project and toolchain locks, 0 secrets, 12 fail-closed tests | pass |
| Specification | `kcode spec:check` | nothing failed | 8 checks passed, 0 warnings | pass |
| Examples (§17.3) | `kcode docs:examples:run` | every example that is not illustrative runs | 43 run, 0 illustrative | pass |

Complexity accepts 2 legacy breaches (§13.2), listed in `tools/complexity-baseline.json`:

- `TreeMapNode::__construct` (parameters): A red-black tree node of the public API (@api): key, value, colour and the three links are promoted public properties, and TreeMap reads and rewires them directly. A parameter object would change the constructor every caller uses (§32.3).
- `TreeNode::__construct` (parameters): A binary tree node of the public API (@api): key, value and the three links are promoted public properties, the shape every tree in the package builds on. A parameter object would change the constructor every caller uses (§32.3).

## Reproduction

[CI run 52389840935](https://github.com/KaririCode-PHP/data-structure/actions/runs/52389840935) ran every check above except coverage and the instruction counts,
which CI does not repeat. Coverage ran on the same revision in a container without network, with PCOV for lines and Xdebug for branches, PHP 8.4.27: `kcode test --coverage`, and PHPUnit with `--path-coverage`.
The instruction counts ran in a container without network, with Valgrind 3.24.0 and PHP 8.4.28, the build of the baseline.

## Not automated

An independent reviewer decided these gates on 2026-12-28, on revision
`f94f6675c33798bdf1fae4bf604d078af3a56ddc`. The reviewer is an AI agent (Claude) that wrote
none of the changes. Another such agent had reviewed the library in depth before.

| Gate | Decision | What it rests on |
|---|---|---|
| G2, the content: C1–C5 of §17.1, the README rules of §17.2, and whether each document serves its kind (§17.6) | Accepted | An earlier review checked both READMEs, SECURITY.md, the docblocks and the changelog against the code. This review read every change since then and the whole 2.1.0 section; the version, the supported versions and the required kariricode/exception ^3.0 agree in all documents. The sentence on who has to change code for Exception 3 was corrected, and so were two version names in the quality record of an earlier revision. |
| G3: a manual review for P0 issues | Accepted, no P0 | An earlier review found no critical defect and compared the heap with a plain model over 6,000 random cases. No code under src/ has changed since then. This review found no use of the exception classes that Exception 3.0 replaced, ran the exception tests with Exception 3.0.1, and tried a comparison that throws, an unknown heap type and a serialized map with an object key: all three behave as in 2.0.1 and as the documentation or the open issue says. |
| G4: the declared levels have evidence | Accepted | An earlier review accepted the ASVS 5.0 level 1 map after its row on resource use was corrected to say that no collection caps its size; neither the map nor the code has changed since. This review ran the 27 conformance tests, which check the ARFA 1.3 level 1 rules and the declarations in composer.json: all passed. |

The decision covers the commits after that revision as well: they add 3 corrections of documents in the reviewer's own words and this record,
and change nothing else.

The review does not cover the figures of the quality gates, which the quality record states separately. When a compareTo() throws during poll() or remove() of a BinaryHeap, the element is lost and the order of the rest is no longer right, as in 2.0.1; the correction is an open issue. A HashMap with object keys should not be serialized, as the README says. Collections have no size limit, so the application must bound what it stores.
