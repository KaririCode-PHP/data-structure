# ADR-004 — Object keys are local to a live map

**Status:** Proposed
**Date:** 2026-12-29

## Context

HashMap stores an object identity alongside its entry. Serialization preserves
the stored hash but restoring the key creates an object with a new identity.
The restored key may therefore miss its own entry.

## Decision

Keep serialization of maps with object keys unsupported in 2.x. Export stable
scalar identifiers and values instead and insert them into a new map on load.
Do not add a magic restoration hook to the domain model.

## Consequences

This preserves the existing API and conformance checks. A portable object-key
format would need explicit identity and collision rules before adoption.
