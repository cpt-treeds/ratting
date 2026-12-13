# Windows EVE combat-log uploader

This adds a per-character authenticated upload path and stores parsed outgoing combat observations. It does **not** currently count NPC kills: EVE combat logs in the supplied samples contain damage qualities such as Hits and Wrecks, not an explicit verified NPC destruction event. Never treat Wrecks, damage, or bounty ticks as a kill.

## 1. Apply the migration

After updating the plugin:

```bash
docker compose exec front php artisan migrate --force
```

## 2. Create a token for each character

Run this inside the SeAT Docker project directory:

```bash
docker compose exec front php artisan ratting:generate-combat-log-token CHARACTER_ID
```

Run it once for every character that should upload logs. Copy each token immediately; it is displayed only once. The ID in the log filename suffix (for example `..._2123610436.txt`) identifies which token to use. Running the command again for the same character rotates and invalidates its old token. Treat tokens like passwords.

## 3. Start the Windows 11 uploader

Copy `scripts/Upload-EveGamelogs.ps1` from this repository to the Windows PC. Open PowerShell and run:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\Upload-EveGamelogs.ps1 -ServerUrl "https://YOUR-SEAT-HOST" -CharacterId "2123610436" -Token "YOUR_CHARACTER_TOKEN"
```

The default folder is `%USERPROFILE%\Documents\EVE\logs\Gamelogs`. The script watches only files ending in `_CHARACTERID.txt` and uploads changed files every 30 seconds. Start one script process per character, using that character's ID and token. This prevents logs from different clients being attributed to the wrong character. Do not share tokens between characters.

## 4. Verify uploads

Successful uploads return JSON with `combat_observations_new` and `kills_recorded: 0`. Re-uploading a growing log is safe: individual observations are deduplicated per character.

## Security and current scope

- HTTPS is required in normal use; do not send tokens over public plain HTTP.
- Upload tokens are stored as SHA-256 hashes and can be rotated with the Artisan command.
- Each request is limited to 20 MB and must resemble an EVE Gamelog text file.
- The endpoint stores parsed outgoing combat observations, not the raw uploaded file.
- The token is bound to one character ID. Only run token-generation commands as a trusted SeAT server administrator.
- The supplied logs do not establish an unambiguous NPC ship destruction line. Therefore this first ingestion version does not write `npc_kill` events and the battleship/dreadnought/titan totals remain unchanged until a verified kill signal and ship-class mapping are implemented.
