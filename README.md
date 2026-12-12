# SeAT Ratting Tracker

**Current version: 0.1.0** · **Compatibility: SeAT 5 / PHP 8.2**

A SeAT 5 plugin for ratting statistics. The dashboard is account-scoped: it includes **only characters linked to the currently logged-in SeAT user**. It does not aggregate corporation or alliance characters.

## Versioning

The plugin follows Semantic Versioning (MAJOR.MINOR.PATCH). The canonical release version is recorded in VERSION and mirrored in composer.json. PHP source files also carry an @version header. Release history is maintained in CHANGELOG.md.

## Dashboard
- Today's, this month's and lifetime bounty income in ISK
- Battleships, Dreadnoughts and Titans recorded today, this month and lifetime
- Income totals for each character linked to the SeAT account
- Combined totals across those linked characters

## SeAT 5 compatibility
- PHP 8.2 and Laravel 10
- SeAT plugin service provider: Seat\Services\AbstractSeatPlugin
- Package type: seat-plugin
- SeAT sidebar integration and namespaced route
- Package-prefixed database table; no changes to SeAT core tables

## Data source limitations
Bounty income is intended to be synchronized from ESI character wallet journal entries of type bounty_prizes. The ESI wallet journal is paginated and requires the appropriate character authorization. The sync job is not implemented yet.

ESI does not expose a complete feed of individual NPC rat kills. Ship-class kill counts therefore require a trusted local EVE log collector or another verified source. Do not infer battleship, dreadnought or titan kills from bounty transactions.

## Docker installation
See docs/DOCKER.md. Normal Docker plugin installation requires the package to be published on Packagist. For local development, use the SeAT Docker packages/override.json mechanism.

## Status
This is a SeAT 5-oriented scaffold, **not yet a fully working automatic tracker**. ESI wallet synchronization, verified NPC log ingestion, tests and a live SeAT 5 Docker smoke test remain outstanding.
