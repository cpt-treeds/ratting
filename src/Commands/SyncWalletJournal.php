<?php
/**
 * @version 0.3.0
 */

namespace CptTreeds\\SeATRatting\\Commands;

use Illuminate\\Console\\Command;
use Illuminate\\Support\\Facades\\DB;
use Throwable;

/**
 * Imports bounty-prize wallet journal entries already synchronized by SeAT.
 *
 * SeAT's own ESI wallet journal job handles ESI pagination, token refresh,
 * scope checks and rate limiting. This command deliberately consumes SeAT's
 * local wallet-journal table instead of issuing duplicate ESI requests.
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
            ->where('amount', '>', 0)
            ->orderBy('date');

        if ($characterId = $this->option('character')) {
            $query->where('character_id', (int) $characterId);
        }

        $imported = 0;
        $query->chunkById(500, function ($entries) use (&$imported) {
            foreach ($entries as $entry) {
                try {
                    DB::table('cpt_treeds_ratting_events')->updateOrInsert(
                        [
                            'source' => 'seat_wallet_journal',
                            'source_event_id' => $entry->character_id . ':' . $entry->id,
                        ],
                        [
                            'character_id' => $entry->character_id,
                            'event_type' => 'bounty',
                            'ship_class' => null,
                            'amount_isk' => (int) round((float) $entry->amount),
                            'occurred_at' => $entry->date,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                    $imported++;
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
        }, 'id', 'id');

        $this->info(sprintf('Ratting Tracker imported/updated %d bounty-prize wallet entries.', $imported));

        return self::SUCCESS;
    }
}
