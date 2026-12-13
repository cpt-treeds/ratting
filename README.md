# SeAT Ratting Tracker

**Current version: 0.4.0-dev** · **Compatibility: SeAT 5 / PHP 8.2**

A SeAT 5 plugin for ratting bounty statistics. The dashboard is account-scoped: it includes only characters linked to the currently logged-in SeAT user.

## Features

- Imports character wallet journal entries with ESI ref_type `bounty_prizes`.
- Uses SeAT's existing ESI wallet-journal synchronization, token handling, pagination and scope checks.
- Imports are idempotent: the character ID and ESI journal reference ID identify each source event.
- A scheduled command imports new entries every five minutes.
- Dashboard totals show today, this month, lifetime and per-character bounty ISK.
- Per-character Windows combat-log upload tokens and an uploader script for Windows 11.
- Deduplicated outgoing combat observations are stored for later NPC-kill analysis; observations are not counted as kills.
- Manual command: `php artisan ratting:sync-wallet-journal`.
- Optional single-character import: `php artisan ratting:sync-wallet-journal --character=CHARACTER_ID`.

## ESI authorization

SeAT's wallet-journal job requires `esi-wallet.read_character_wallet.v1`. Each character needs a valid SeAT token with this scope. Characters without the scope cannot contribute wallet entries until their owner reauthorizes them with the required permission.

This plugin does not make direct ESI requests. SeAT's ESI integration retrieves the wallet journal into its `character_wallet_journals` table; this plugin imports the `bounty_prizes` rows into its own table.

## Windows combat-log uploader

See [docs/COMBAT-LOG-UPLOADER.md](docs/COMBAT-LOG-UPLOADER.md) for per-character token generation and the Windows 11 PowerShell uploader. The first ingestion release stores deduplicated outgoing combat observations. It deliberately does not infer kills from damage messages or Wrecks results.

## Data limitations

Wallet journal bounty entries provide ISK income, not a complete list of NPC kills. ESI wallet journal data cannot identify battleship, dreadnought or titan kill counts. Those statistics remain unavailable until a separate, verified kill-event source is connected; bounty income is never used to guess ship kills.

## Installation

See [docs/DOCKER.md](docs/DOCKER.md). After installation and migrations, verify the command with:

```bash
php artisan ratting:sync-wallet-journal
```

The Laravel scheduler must be running in SeAT's scheduler container for automatic five-minute imports.
