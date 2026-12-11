# Implementation notes

## Daily and monthly accounting
Events are stored with UTC occurrence timestamps. Today and month totals use the configured application timezone boundaries. The daily history currently groups by UTC date; production work should align this grouping with the configured timezone.

## ESI bounty synchronization
Implement a scheduled SeAT job that obtains an authorized character token with wallet-journal scope, reads all ESI character wallet journal pages, filters entries with ref_type bounty_prizes, and inserts one event per journal ref_id. Store source=esi_wallet_journal, source_event_id=ref_id, amount_isk, character_id and the ESI date. The unique source/event constraint makes polling idempotent. Persist pagination state and handle ESI rate limits and revoked tokens.

## NPC kill ingestion
ESI does not expose a complete feed of individual NPC rat kills. Connect a trusted local collector that emits a stable event ID, character ID, ship class (battleship, dreadnought, titan) and UTC timestamp. Authenticate the collector with a signed credential, rate-limit it, enforce character ownership and reject replayed event IDs.

## SeAT integration checklist
- Register the package through Composer/Laravel package discovery.
- Confirm the installed SeAT 5 navigation registration API and add a Ratting menu item.
- Apply SeAT per-character visibility policy to dashboard queries.
- Add queued ESI wallet journal synchronization and a scheduled command.
- Add a signed collector endpoint and automated tests.
- Test timezone boundaries, duplicate journal refs, pagination and multi-character access.
