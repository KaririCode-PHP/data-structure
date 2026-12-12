# QD-V460-COMPLIANCE: kariricode/data-structure

Quality record against KaririCode Specification 4.6.0 (§29.4), written from
measured runs: the CI run of `main` at `1ab5b21908a31f685e043e371525f979f2ebfe18`
(2026-12-12), [run 48994120211](https://github.com/KaririCode-PHP/data-structure/actions/runs/48994120211), on PHP 8.4.28 with KaririCode Devkit
1.8.0 (`kcode.phar`, SHA-256
`ceb1ad0875cf3ddeea85d073d5339d8b768903a0b3b40a8b9b3ce059338d025d`) and the
tools locked in `devkit.lock`. The component version is the next release
from this revision (1.2.x-dev).

**Status: INCOMPLETE** — every check that ran passed; not run in CI: Complexity, Mutation, Security.

**Standards:** Specification 4.6.0; ARFA 1.3 level 1; ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`).

## Gates (§29.1)

| Check | Command | Budget | Measured | Result |
|---|---|---|---|---|
| Code style | `kcode quality` | 0 files to fix, @PER-CS3x0 | kcode quality: passed | pass |
| Static analysis | `composer phpstan` | level max, 0 errors, no baseline | kcode quality: passed | pass |
| Type coverage | `composer psalm` | error level 1, 0 errors, no baseline | kcode quality: passed | pass |
| Complexity | `composer complexity` | §13 budgets | — | not run in CI |
| Algorithmic cost | `kcode perf:audit` | 0 findings outside the baseline | 13 file(s) in 37 ms, 0 finding(s), 0 accepted by the baseline | pass |
| Unit tests | `kcode quality` | every suite passes; failOn* set | kcode quality: passed | pass |
| Mutation | `composer mutation` | MSI and covered MSI ≥ 80% | — | not run in CI |
| Security | `composer security` | no advisory; secret scan clean | no advisory | not run in CI |
| Specification | `kcode spec:check` | 0 failed | passed (7 passed, 1 warning(s), 0 failed, 0 incomplete) | pass |
| Examples (§17.3) | `kcode docs:examples:run` | 0 failed | 14 examples: 14 passed, 0 failed, 0 illustrative not run. | pass |

PHPStan and Psalm run without a baseline, and the `perf:audit` baseline is empty. `psalm.xml` suppresses `MixedAssignment` (see the file).

## Reproduction

CI repeats every row above on each push to `main` ([run 48994120211](https://github.com/KaririCode-PHP/data-structure/actions/runs/48994120211)).

## Not automated

Open, not scored (E-006):

- G2: the content criteria C1–C5 of the documentation, beyond the examples
  that run.
- G3: a manual review for P0 issues.
- The coverage floors of §19.5: CI does not publish a coverage report.

## Open items

| Item | Owner |
|---|---|
| Signed tag for the release (§32.2) | author |
| Dependency review in CI needs the repository's dependency graph | author |
