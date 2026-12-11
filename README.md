# SeAT Ratting Tracker

A SeAT 5 extension for tracking ratting bounty income and NPC ship kills per character.

## Dashboard metrics
- ISK earned today
- ISK earned this month
- Lifetime bounty ISK
- Battleships, Dreadnoughts and Titans recorded today, this month and lifetime
- Daily income and kill history suitable for charting
- Per-character totals and an all-character aggregate

## Data sources and accuracy

**Bounty income:** sourced from EVE ESI character wallet journal entries of type `bounty_prizes`. The ESI wallet journal is paginated and access requires the relevant character authorization. The sync worker must persist each journal reference once and use the journal's `date` as the event time.

**NPC ship kills:** ESI does not provide a complete per-character feed of every NPC rat kill. The counters therefore require a trusted local EVE log collector or another verified source that emits classified NPC kill events. This project must not infer NPC kill counts from bounty transactions.

## Event model

All records are stored as immutable events with a unique source ID and UTC occurrence time. Daily and monthly figures are aggregated from the event timestamp in the configured application timezone. This keeps historical totals correct and prevents duplicate imports.

## Status

Initial project scaffold. The SeAT-specific ESI token/job integration and a production-grade authenticated log collector are still required before describing this as fully automatic. See [docs/IMPLEMENTATION.md](docs/IMPLEMENTATION.md).
