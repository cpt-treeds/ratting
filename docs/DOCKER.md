# SeAT 5 Docker installation

This plugin targets SeAT 5 (PHP 8.2 / Laravel 10). It uses the SeAT plugin provider and does not require editing SeAT core files.

## Option A: Install as a community plugin

This is the normal installation method once the Composer package has been published to Packagist:

1. Open `/opt/seat-docker/.env`.
2. Set the plugin list (keep any plugins you already have):

   ```dotenv
   SEAT_PLUGINS=cpt-treeds/seat-ratting-tracker
   ```

3. From `/opt/seat-docker`, rebuild the stack using the compose variant you already use.

   Traefik:

   ```bash
   docker compose -f docker-compose.yml -f docker-compose.mariadb.yml -f docker-compose.traefik.yml up -d
   ```

   Existing reverse proxy:

   ```bash
   docker compose -f docker-compose.yml -f docker-compose.mariadb.yml -f docker-compose.proxy.yml up -d
   ```

4. Check the `front` container logs, then run migrations:

   ```bash
   docker exec front php artisan migrate --force
   ```

5. Sign in to SeAT. The Ratting Tracker entry should appear in the sidebar.

**Important:** this GitHub repository has not yet been published to Packagist. The `SEAT_PLUGINS` line will not install it until that publication exists.

## Option B: Local development in SeAT Docker

For testing directly from a cloned working tree, use SeAT's development package override:

1. Clone this repository into the Docker wrapper's `packages` directory:

   ```bash
   mkdir -p packages/cpt-treeds
   git clone https://github.com/cpt-treeds/ratting.git packages/cpt-treeds/ratting
   ```

2. Create or update `packages/override.json`:

   ```json
   {
     "autoload": {
       "CptTreeds\\\\SeATRatting\\\\": "packages/cpt-treeds/ratting/src/"
     },
     "providers": [
       "CptTreeds\\\\SeATRatting\\\\RattingServiceProvider"
     ]
   }
   ```

3. Restart the SeAT Docker stack. The SeAT 5 application container is named `front`:

   ```bash
   docker compose up -d
   docker exec front php artisan migrate --force
   ```

## Current feature status

The dashboard is restricted to `auth()->user()->characters`, so it aggregates only the characters linked to the signed-in SeAT account. It does not show corporation/alliance-wide data.

The database and dashboard scaffold are present. The ESI wallet-journal sync job, NPC log collector, automated tests and successful live Docker smoke test still need to be completed before this should be called production-ready.
