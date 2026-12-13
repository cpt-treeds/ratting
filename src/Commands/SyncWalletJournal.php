<?php
/**
 * @version 0.3.0
 */

namespace CptTreeds\SeATRatting\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Imports bounty-prize wallet journal entries already synchronized by SeAT.
 *
 * SeAT's own ESI wallet journal job handles ESI pagination, token refresh,
 * scope checks and rate limiting. This command consumes SeAT's local
 * wallet-journal table instead of issuing duplicate ESI requests.
 */
class SyncWalletJournal extends Command
{
    protected $signature = 'ratting:sync-wallet-journal {--character= : Only import one character ID}';
    protected $description = 'Import SeAT character wallet bounty-prize entries into Ratting Tracker';

    public function handle(): int
    {
        if (! DB::getSchemaBuilder()->hasTable('character_wallet_journals')) {
            $this->error('SeAT character_wallet_journals table is missing. Check that the SeAT ESI migrations have run.');
            return self::FAILURE;
        }

        if (! DB::getSchemaBuilder()->hasTable('cpt_treeds_ratting_events')) {
            $this->error('Ratting Tracker table is missing. Run php artisan migrate --force first.');
            return self::FAILURE;
        }

        $query = DB::table('character_wallet_journals')
            ->where('ref_type', 'bounty_prizes')
            ->whereNotNull('amount')
            ->where('amount', '>', 0);

        if ($characterId = $this->option('character')) {
            $query->where('character_id', (int) $characterId);
        }

        $imported = 0;
        // Laravel's chunk() requires deterministic ordering.
        $query->orderBy('id')->chunk(500, function ($entries) use (&$imported) {
            foreach ($entries as $entry) {
                try {
                    $imported += DB::table('cpt_treeds_ratting_events')->insertOrIgnore([
                        'character_id' => $entry->character_id,
                        'source' => 'seat_wallet_journal',
                        'source_event_id' => $entry->character_id . ':' . $entry->id,
                        'event_type' => 'bounty',
                        'ship_class' => null,
                        'amount_isk' => (int) round((float) $entry->amount),
                        'occurred_at' => $entry->date,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (Throwable $exception) {
                    report($exception);
                    $this->warn(sprintf(
                        'Could not import wallet entry %s for character %s: %s',
                        $entry->id,
                        $entry->character_id,
                        $exception->getMessage()
                    ));
                }
            }
        });

        $this->info(sprintf('Ratting Tracker imported %d new bounty-prize wallet entries.', $imported));

        return self::SUCCESS;
    }
}
