# ADR-004 — Object keys are local to a live map

**Status:** Accepted
**Date:** 2026-12-30

## Context

HashMap retains object-key references and indexes entries by their runtime
identity. Identity is valid only for the lifetime of the object. A restored
object is a new identity, not a continuation of the original one. A native
serialization round trip is not an identity-preserving map format.

## Decision

Object keys are supported only in a live map. Native serialization and restoration
of maps containing object keys are outside the supported API, in every release.
Do not add serialization hooks or restore runtime object hashes. Persistence is
an application boundary: choose stable scalar identifiers, export explicit
identifier/value records through an appropriate external serializer, and build
a new map on load using those identifiers. Reject ambiguous or duplicate
identifiers according to the application's domain rules.

Retain distinct live objects as distinct keys even when their values compare
equal; do not reinterpret object equality as identity. Existing scalar-key
normalization is unchanged. Do not mix scalar and object-key domains.

## Consequences

This preserves live-map semantics without pretending that a process-local
identity is a portable identifier. There is no guarantee for native serialized
formats. A future portable object-key format would require an explicit identity
contract, lifecycle and collision rules, plus a separate architectural decision.
