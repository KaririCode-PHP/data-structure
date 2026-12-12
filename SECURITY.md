# Security Policy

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
- **Ordering.** `TreeMap`, `TreeSet` and `BinaryHeap` compare keys with the
  comparison they are given; keys of mixed types compare as PHP compares
  them, so validate keys from untrusted input first.

ASVS 5.0 level 1 is declared in `composer.json`; the behaviour above maps to
V15 (secure coding: resource limits are the caller's). Quality status: the
CI gates of each release.
