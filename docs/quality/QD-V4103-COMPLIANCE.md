# QD-V4103-COMPLIANCE: kariricode/data-structure

**Status: INCOMPLETE — not admitted.** Release candidate 2.0.2, review on
2026-12-27. Measured revision: `5c20dea807799665af746a221250d5b6e8e34ee8`
([PR #28](https://github.com/KaririCode-PHP/data-structure/pull/28),
[CI 52110141777](https://github.com/KaririCode-PHP/data-structure/actions/runs/52110141777)).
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
| Coverage | `kcode test --coverage` and `kcode run phpunit --coverage-text --path-coverage` | §19.5 line and branch floors | 97.74% lines (520/532, PCOV 1.0.12); Xdebug branch report has not completed | INCOMPLETE (branches pending) |
| Mutation | configured Infection command | MSI and covered MSI ≥ 80% | reported covered MSI 85%, 100% mutation code coverage; generated / directly killed / escaped / timeouts / errors: 545 / 448 / 78 / 19 / 0 | PASS (review anomalies separately) |
| Specification | `kcode spec:check` | zero failures/incomplete | 7 passed, 1 version warning | PASS |
| Examples | `kcode docs:examples:run` | no failed examples | 14 passed, 0 illustrative skipped | PASS |
| Secret scan and fail-closed | `kcode secret:scan`, `kcode test --group=fail-closed` | zero findings; all security rejection tests pass | CI passed; 12 / 20 tests / assertions | PASS |
| Ordinary dependency audits | configured `composer security` | no advisory | CI passed on both locks | PASS |
| SBOM | `kcode sbom` | zero unresolved requirements | 113 component(s) (2 runtime, 0 development, 111 toolchain), 209 dependency edge(s), 0 unresolved requirement(s) | PASS |
| G6 combined security | `kcode security:scan` | all selected providers complete, zero blocking findings | 4 of 6 complete; 2 isolated Composer reports unavailable | INCOMPLETE |

## Formal performance

Valgrind 3.24.0; PHP 8.4.28; baseline uses the same PHP version.
Uninstrumented steady-pass methodology and the tolerance of 1% remain unchanged.
No benchmark or baseline was updated in this review.

| Lane | Committed baseline | Measured instructions | Change | GC runs |
|---|---:|---:|---:|---|
| data-structure-ops/opcache | 13,113,123 | 13,112,859 | -0.0020% | 0/0 |
| data-structure-ops/jit | 13,150,380 | 13,150,152 | -0.0017% | 0/0 |

## Owner-governed G6 (§24)

The maintainer approved the six-provider configuration and the medium blocking
policy under §24.3. Raw owner-configuration digest:
`07382ee5a9693009edc32221cdc75ce8951f3ebcea7e2a52bd64f801c8b91894`; raw policy digest:
`7ea49710bc6e7d638b83fec1c08efb065a69e2e5865c3d37f87d8bfd4528dbf2`. The scan binds the clean candidate revision and source archive
digest `7fdd91c6831bb8666dc619325a21506063c336d335b8f5a7e2daa37cb1e6bcd8`. Normalized evidence SHA-256:
`7d559d3592d0d7c4173cc20a0ecf3c0e8ddea34a09f972433772530b2d84dd21`.

Gitleaks 8.30.1, OpenGrep 2.2.0 source and configuration checks, and Psalm
6.19.1 taint analysis each completed with zero findings. Psalm ran with
single-CPU affinity to avoid a platform IPC-socket restriction, with the
same pinned provider and configuration. No finding or scope was suppressed.

Both isolated Composer 2.11.4 audits returned no admissible report; a
separate exact-environment diagnostic reproduced cURL error 6, failure
to resolve the official Packagist host. The ordinary CI audits are recorded
separately and cannot replace the mandatory owner-governed reports. The
overall G6 verdict is INCOMPLETE; zero completed-provider findings does not
establish security admission.

## Remaining review

The two existing public constructor parameter-count entries remain documented in tools/complexity-baseline.json; no new entries. No independent full-source review is claimed.

The CI result does not establish independent review of all C1–C5
documentation criteria (G2) or no P0 across the whole package (G3).
The reported mutation timeouts/errors remain visible, not counted as direct
kills in this record. Record and resolve their disposition, complete any
missing coverage evidence, and rerun the full owner-governed G6 on an
authorized runner that can reach the advisory source. No release or signed
tag should proceed until the applicable gates are satisfied.
