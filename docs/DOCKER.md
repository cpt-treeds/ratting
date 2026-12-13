# SeAT 5 Docker installation

This plugin targets SeAT 5 (PHP 8.2 / Laravel 10).

## Install the plugin

Follow the installation method you already use for the plugin. For local development in SeAT Docker, keep the package in the Docker wrapper's packages directory and register it through packages/override.json as described by the SeAT Docker documentation.

After the plugin is installed, rebuild/restart the SeAT stack and run the migration:

```bash
docker compose exec front php artisan migrate --force
```

## Wallet bounty synchronization

The plugin reuses SeAT's own ESI wallet-journal integration. SeAT retrieves character wallet journal data into the `character_wallet_journals` database table. The Ratting Tracker command imports positive rows where `ref_type = bounty_prizes`.

The plugin does not trigger or force ESI requests. SeAT's existing character ESI jobs remain responsible for fetching wallet journal data, including pagination, token refresh and rate-limit handling.

Run a one-time import manually:

```bash
docker compose exec front php artisan ratting:sync-wallet-journal
```

To import only one character:

```bash
docker compose exec front php artisan ratting:sync-wallet-journal --character=CHARACTER_ID
```

The plugin registers the local database import command with Laravel's scheduler every five minutes, with overlapping runs prevented. This means newly fetched bounty journal rows are imported within the next scheduler interval; it does not mean ESI is polled every five minutes. Ensure the SeAT scheduler container is running normally so Laravel's scheduler executes.

## ESI authorization

Each character must have a valid SeAT token containing `esi-wallet.read_character_wallet.v1`. SeAT's ESI job handles token refresh, scope validation, pagination and ESI rate limits. Characters without the scope will not have wallet-journal entries available for import; reauthorize those characters in SeAT with the wallet scope.

## Data limitations

Wallet journal bounty entries provide ISK income but do not identify the NPC ship class destroyed. Battleship, dreadnought and titan kill totals remain unavailable until a separate verified NPC-kill source is integrated.
