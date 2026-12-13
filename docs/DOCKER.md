# SeAT 5 Docker installation

This plugin targets SeAT 5 (PHP 8.2 / Laravel 10).

## Update an existing Docker installation

From the SeAT Docker directory on the server:

```bash
docker compose exec front sh -lc 'cd /var/www/seat && composer update cpt-treeds/seat-ratting-tracker'
docker compose exec front php artisan migrate --force
```

This updates the plugin dependency and applies any new plugin migrations. Do not run a broad `composer update`; update only this package.

## Install the plugin

Follow the installation method you already use for the plugin. For local development in SeAT Docker, keep the package in the Docker wrapper's packages directory and register it through packages/override.json as described by the SeAT Docker documentation.

After the plugin is installed, rebuild/restart the SeAT stack and run the migration:

```bash
docker compose exec front php artisan migrate --force
```

## Wallet bounty synchronization

The plugin reuses SeAT's own ESI wallet-journal integration. SeAT retrieves character wallet journal data into the character_wallet_journals database table. The Ratting Tracker command imports positive rows where ref_type = bounty_prizes.

Run a one-time import manually:

```bash
docker compose exec front php artisan ratting:sync-wallet-journal
```

To import only one character:

```bash
docker compose exec front php artisan ratting:sync-wallet-journal --character=CHARACTER_ID
```

The plugin registers the import command with Laravel's scheduler every five minutes. Ensure the SeAT scheduler container is running normally so schedule:run is executed.

## Windows combat-log uploader

See [COMBAT-LOG-UPLOADER.md](COMBAT-LOG-UPLOADER.md). Generate a per-character token with:

```bash
docker compose exec front php artisan ratting:generate-combat-log-token CHARACTER_ID
```

Run the Windows PowerShell uploader with the token and your SeAT HTTPS URL.

## ESI authorization

Each character must have a valid SeAT token containing esi-wallet.read_character_wallet.v1. SeAT's ESI job handles token refresh, scope validation, pagination and ESI rate limits. Characters without the scope will not have wallet-journal entries available for import; reauthorize those characters in SeAT with the wallet scope.

## Data limitations

Wallet journal bounty entries provide ISK income but do not identify the NPC ship class destroyed. Battleship, dreadnought and titan kill totals remain unavailable until a separate verified NPC-kill source is integrated.
