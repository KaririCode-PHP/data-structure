# QD-V4103-COMPLIANCE: kariricode/data-structure

**Status: INCOMPLETE — not admitted.** Release candidate 2.0.2, review on
2026-12-27. Measured revision: `3ab0dc8098c254e3cfae6f0c477656dc24f24071`
([PR #28](https://github.com/KaririCode-PHP/data-structure/pull/28),
[CI 52111000792](https://github.com/KaririCode-PHP/data-structure/actions/runs/52111000792)).
The candidate's release metadata is prepared; no release is asserted by this
record. All applicable gates must be verified again for the revision published
under a signed tag.

**Standards:** current normative Specification 4.10.3; existing package
declaration 4.8.1, ARFA 1.3 level 1, ASVS 5.0 level 1. The signed
DevKit 1.14.0 PHAR has SHA-256
`02abb14ae870e1a0c11c337f031057e48ac8541bba5bc97f5600d2f0f260e86b`.
It bundles Specification 4.10.1. The later E-100 exception transport is
exclusive to the Parser; 4.10.3 changes no normative rule. No claim of new
conformance level is made.

## Gate record (§29.1)

| Check | Command | Budget | Measured result | Status |
|---|---|---|---|---|
| Style | `composer cs-check` | zero fixes | CI passed | PASS |
| PHPStan | `composer phpstan` | level max, zero errors | CI passed | PASS |
| Psalm | `composer psalm` | errorLevel 1, zero errors | CI passed; local serial analysis also passed | PASS |
| Complexity | `composer complexity` | §13 | 148 methods; 2 existing parameter-object compatibility entries | PASS |
| Algorithmic cost | `kcode perf:audit` | no unaccepted findings | zero findings | PASS |
| Instruction gate | `kcode perf:cachegrind --json` | 1% per lane | exact lanes below | PASS |
| Unit and conformance tests | `kcode test` and configured suites | all pass | 206 / 1,612,225 tests / assertions | PASS |
| Coverage | `kcode test --coverage` and `kcode run phpunit --coverage-text --path-coverage` | §19.5 line and branch floors | 97.74% lines (520/532); 96.69% branches (467/483), conservative Xdebug 3.4.5 lower bound over all src, 205 tests/4039 assertions | PASS (measured predecessor) |
| Mutation | configured Infection command | MSI and covered MSI ≥ 80% | reported covered MSI 85%, 100% mutation code coverage; generated / directly killed / escaped / timeouts / errors: 545 / 448 / 78 / 19 / 0 | PASS (review anomalies separately) |
| Specification | `kcode spec:check` | zero failures/incomplete | 7 passed, 1 version warning | PASS |
| Examples | `kcode docs:examples:run` | no failed examples | 14 passed, 0 illustrative skipped | PASS |
| Secret scan and fail-closed | `kcode secret:scan`, `kcode test --group=fail-closed` | zero findings; all security rejection tests pass | CI passed; 12 / 20 tests / assertions | PASS |
| Ordinary dependency audits | configured `composer security` | no advisory | CI passed on both locks | PASS |
| SBOM | `kcode sbom` | zero unresolved requirements | 113 component(s) (2 runtime, 0 development, 111 toolchain), 209 dependency edge(s), 0 unresolved requirement(s) | PASS |
| G6 combined security | `kcode security:scan` | all selected providers complete, zero blocking findings | six complete, zero findings; hosted independent verification passed | PASS (measured predecessor) |

## Formal performance

Valgrind 3.24.0; PHP 8.4.28; baseline uses the same PHP version.
Uninstrumented steady-pass methodology and the tolerance of 1% remain unchanged.
No benchmark or baseline was updated in this review.

| Lane | Committed baseline | Measured instructions | Change | GC runs |
|---|---:|---:|---:|---|
| data-structure-ops/opcache | 13,113,123 | 13,112,859 | -0.0020% | 0/0 |
| data-structure-ops/jit | 13,150,380 | 13,150,145 | -0.0018% | 0/0 |

## Owner-governed G6 (§24)

The maintainer approved all six providers and the medium blocking policy.
Independent [owner-controlled hosted run 52112081411](https://github.com/KaririCode-PHP/devkit/actions/runs/52112081411)
bound the clean consumer revision `3ab0dc8098c254e3cfae6f0c477656dc24f24071`
(tree `ad49b98e27245bd737f209947fe614187004ede1`, archive SHA-256
`7585dd636617d0b39bb289ab69865337fe9a47d852712265451dbfb6f7fba761`) to owner-control revision
`436c8ef5a44913debd2dbfc268f13c21a4e4b2e1` and manifest SHA-256
`3b5c9e91b0d5ef0c40b803949a73168b44d3c1e60be56438fe5249f59c214ba7`.
The approved relocated configuration's raw SHA-256 is
`b703af954518c72d69eab9cf33c8060a2964c374592fc427b7d09c12248dc71d`;
the raw policy SHA-256 is
`7ea49710bc6e7d638b83fec1c08efb065a69e2e5865c3d37f87d8bfd4528dbf2`.
The downloaded GitHub artifact SHA-256 is
`6d2feb56c9ffd9d1ee34a127bbe81e65277f1216013dd22aca45ef1c8bbf74ed`; normalized security evidence SHA-256:
`bf1d8431cfe2e9f8a0c7f41fa05bb72d0667b5018cbe6902c65051a5963fc17a`.

The artifact ZIP digest matches GitHub metadata; all embedded manifest hashes,
consumer source archive and both committed locks plus the provisioned toolchain
lock were independently recomputed. Composer 2.11.4 runtime and toolchain
audits, Gitleaks 8.30.1, OpenGrep 2.2.0 source and configuration, and Psalm
6.19.1 taint each completed with zero findings. Secret scan, secret self-test,
fail-closed (12 / 20 tests / assertions), scan and verification exits were all
zero, and the recomputed decision was `passed: true` with no reasons. No
fallback or scope suppression occurred. This supersedes the earlier local
network-blocked scan for this exact predecessor; the documentation follow-up
requires fresh revision-bound evidence.

## Coverage measurement scope

The regular CI suite passed in full. Authentic Xdebug path instrumentation
on the entire suite did not complete in the allotted local run due to the
resource-intensive `redBlackRulesHoldAfterRandomInsertionsAndRemovals` test. A second coverage-only run measured
all source files and every other test. Its branch and line ratios are a
conservative lower bound: including the remaining test can only add covered
branches/lines, not reduce the denominator. No production source, coverage
filter, required full-suite test or threshold was changed. No full-suite path
coverage completion is claimed.

## Remaining review

The two existing public constructor parameter-count entries remain documented in tools/complexity-baseline.json; no new entries. No independent full-source review is claimed.

The CI result does not establish independent review of all C1–C5
documentation criteria (G2) or no P0 across the whole package (G3).
The reported mutation timeouts/errors remain visible, not counted as direct
kills in this record. Record and resolve their disposition, complete any
remaining coverage evidence and rerun the full owner-governed G6 for the
new documentation-bound revision. No release or signed
tag should proceed until the applicable gates are satisfied.
