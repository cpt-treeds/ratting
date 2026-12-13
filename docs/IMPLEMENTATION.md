# Implementation notes

## Wallet bounty synchronization

SeAT already owns the character ESI wallet-journal integration. Its `Seat\\Eveapi\\Jobs\\Wallet\\Character\\Journal` job uses the `esi-wallet.read_character_wallet.v1` scope, handles ESI pagination and writes entries to `character_wallet_journals`.

The plugin command `ratting:sync-wallet-journal` reads that local SeAT table and imports positive entries whose `ref_type` is `bounty_prizes`. The plugin does not duplicate ESI requests or token handling.

Each event is keyed by source `seat_wallet_journal` and source event ID `character_id:journal_id`, so repeated runs update the same event rather than creating duplicates. The command can be run manually or is scheduled every five minutes through Laravel's scheduler.

## Account privacy

Dashboard queries must remain restricted to `auth()->user()->characters`. Do not aggregate corporation or alliance characters into a user's view.

## NPC kill ingestion

ESI wallet journal entries do not identify individual NPC ships destroyed. Do not infer battleship, dreadnought or titan kill counts from bounty transactions. A separate verified collector is required before those dashboard metrics can be populated.

## Operational checks

- Run `php artisan migrate --force` after installing the plugin.
- Run `php artisan ratting:sync-wallet-journal` once to import existing SeAT bounty journal entries.
- Ensure the SeAT scheduler container runs Laravel's scheduler.
- Verify each character has a SeAT token with `esi-wallet.read_character_wallet.v1`.
- Check duplicate imports, timezone boundaries and per-user character visibility.
