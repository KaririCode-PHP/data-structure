# Security Policy

## Policy boundaries

This policy covers official KaririCode releases and this repository's
published material. An upstream flaw is in scope even if first found in a
downstream application. Use synthetic data in reports; do not send credentials,
customer data, or production dumps.

Application teams review their integrations and operate their own deployments.
This policy does not offer incident response for third-party systems, a fixed
service level, or any additional warranty. It does not change the applicable
license, separate written agreements, or rights and obligations under
applicable law. This policy is not permission to test any system.

Email [security@kariricode.org](mailto:security@kariricode.org) to report privately.

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/data-structure/security/advisories/new),
not in a public issue. Include the affected version, a description and, if
possible, a reproduction.

**Supported versions:** the latest release of the current major version.

Security-relevant behaviour:

- **No I/O.** The collections read no files, open no connections and run no
  code given as data; they hold the values you put in them.
- **Size.** No collection caps its size. One filled from untrusted input
  (a request body, a queue) can exhaust memory: limit the input before it
  reaches the collection.
- **Ordering.** `TreeMap`, `TreeSet` and `BinaryHeap` compare values as
  PHP does; a heap calls `compareTo()` on values that implement `Comparable`.
  Mixed types compare as PHP compares them, so validate keys from untrusted input first.

ASVS 5.0 level 1 is declared in `composer.json`; the behaviour above maps to
V15 (secure coding: resource limits are the caller's). Quality status: the
CI gates of each release.

## Threat model

The assets are collection integrity and the caller's process memory. The input
values, indexes and keys cross the collection boundary, and so does the
`compareTo()` of a value placed in a heap. The package has no service, authentication, network, or persistence
boundary of its own.

| Threat | Control | Residual risk | ASVS 5.0 |
|---|---|---|---|
| Invalid index or key reaches an operation | A read or write of an unavailable index is rejected; an unavailable removal returns false; conversion of a non-array key is rejected | The application validates untrusted values before collection operations | V2 Validation and Business Logic |
| Memory exhaustion | The package rejects an invalid capacity where a structure accepts one | The application bounds the number and size of values before insertion | V15 Secure Coding and Architecture |
| Unsafe comparison code | Structures use PHP's own comparison; only `BinaryHeap` calls code of a value, its `compareTo()` | `compareTo()` is trusted application code | V15 Secure Coding and Architecture |

## ASVS 5.0 requirement map

| Requirement | Level | Component contribution | Application responsibility | Evidence |
|---|---|---|---|---|
| V2.2.1 input validation | 1 | Index and key rejection | Validate untrusted boundary values | ArrayListTest, LinkedListTest, TreeMapTest |
| V15.2.2 resource-demanding operations | 2 | No collection caps its size; a queue or deque refuses an initial capacity below 1 (5400) | Bound collection growth and the cost of `compareTo()` | `ArrayQueueTest::aCapacityBelowOneIsCarriedByTheFailure`; caller limits remain required |

The explicit `fail-closed` group exercises the existing rejection tests:
`kcode test --group=fail-closed`. It is not a substitute for external input
limits or the owner-governed G6 provider evidence.

## Supply chain

The runtime uses two packages: `kariricode/contract` (the interfaces of the
collections and the exception families) and `kariricode/exception` (the bases of
the exceptions). The `composer.lock` and `devkit.lock` files pin the dependency
graph. Both are audited by the security gate, `composer security`, which CI runs
on `main` and on every pull request to it. `composer sbom` writes its CycloneDX
inventory, and since 2.1.0 the GitHub release has it as an asset. CI checks the
SHA-256 of KaririCode DevKit before it runs, and pins every action by its full
commit SHA. Releases use signed tags (§32.2).

## Risk-based remediation targets

For official supported releases, the maintainer applies these verified
severity-based targets (ASVS 5.0 V15.1.1). The targets are calendar days
from confirmed severity:

| Priority | Triage and remediation target |
|---|---|
| Critical or actively exploited | Immediate triage; remediation within 7 days |
| High | Within 30 days |
| Medium | Within 90 days |
| Low | Within 180 days |

Specification §24.6 remains binding, including acknowledgement, confidential
handling, impact assessment, regression testing and coordinated disclosure.
Where another approved policy imposes a stricter deadline, that deadline
applies. A maintainer-approved exception must document the mitigating
controls, reason, responsible owner and an expiry date; an expired exception
requires renewed assessment. The target is a risk-based remediation
objective, not a guarantee or a waiver of a failing security gate.
