# QD-V4103-COMPLIANCE: kariricode/data-structure

**Status: INCOMPLETE — not admitted.** Release candidate 2.0.2 (released as 2.1.0), review on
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

## Independent document and migration review (2.0.2 successor)

The successor documentation changes are confined to docblocks, the README,
this quality record and the changelog. No executable PHP token, dependency
lock, benchmark, test assertion, performance baseline or quality threshold
is changed by this follow-up. Source equality excludes only comments and
whitespace. The 20 `@api` types and the one `@internal` type now have the
five labelled §17.1 criteria and a fenced, asserted PHP example. Each
example exercises the actual shipped type or its public contract. The
standalone onboarding and Portuguese examples are retained. The README
corrects the cost of LinkedList removal by value and BinaryHeap removal by
value, and states key-domain and object-key lifetime limits; these are
clarifications of existing behaviour, not new runtime guarantees.

Local verification on PHP 8.4.29 with admitted DevKit 1.14.2 (PHAR SHA-256
`e327eee05cedd853e5a043468ea4ba194b322067cb03e8df3648e28e92eba637`):
`docs:lint` 10 documents with no issues; `docs:references` no issues
(30 nonlocal references skipped by the command); `docs:examples:run`
35 examples passed, none failed or skipped; `cs:fix --check` zero fixes
in 35 files; `test` 206 tests and 1,612,225 assertions passed.
This is independent evidence for the documentation revision, not an assertion
of the final signed-tag admission verdict.

### Mutation disposition

The most recent predecessor CI for `68999793653d79f3745fda5673bb949c2db8790f`
([run 52146323896](https://github.com/KaririCode-PHP/data-structure/actions/runs/52146323896),
[job 161246695370](https://github.com/KaririCode-PHP/data-structure/actions/runs/52146323896/job/161246695370))
reports 545 generated, 446 directly killed, 78 escaped, 21 timeouts,
no reported errors and 100% mutation code coverage. Reported MSI is 85.69%;
counting only direct test kills gives 446/545 = 81.83%, above the existing
80% floor even without treating a timeout as a kill. The timeouts and
escaped mutants are residual limitations; no equivalence or direct kill
is asserted for them. The successor requires its own fresh CI evidence.

### Retained 2.x compatibility and risk boundaries

The two public constructor parameter-count baselines remain unchanged.
Collection snapshots retain the shared Contract's `getItems` method;
LinkedList's existing PHP `__clone` copies list nodes (not necessarily
payload objects). The public node links and colour operations retain the
2.x compatibility promise, so callers must maintain node topology and
serialize mutations. Arbitrary collection growth is not capped. Heap mode
selection and PHP scalar and object-key normalization remain legacy public
behaviour, with caller preconditions and limitations documented instead of
changing accepted inputs in a patch release. These are explicit inherited
compatibility and correctness risks, not a new §18 exception or a claim
of zero historical deviations. A strict G5 verdict requires the maintainer's
normative disposition of the retained API; no waiver is claimed here.

## Remaining review

The reviewed follow-up corrects the concrete public-type documentation gaps
and all 35 examples run; the content review of public-type C1–C5 is now
recorded above. The migration did not alter the component's risk boundary,
public signatures or runtime instructions. No new P0 was identified in the
reviewed migration and documentation scope; this is not an independent
certification of every original algorithm. The previous coverage measurement
and the exact predecessor's mutation evidence retain their stated scopes.
Fresh revision-bound CI, SBOM and owner-governed G6 remain required, along
with any remaining normative dispositions, before publishing a signed tag.
