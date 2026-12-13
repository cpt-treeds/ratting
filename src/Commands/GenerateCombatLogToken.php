<?php

namespace CptTreeds\SeATRatting\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateCombatLogToken extends Command
{
    protected $signature = 'ratting:generate-combat-log-token {character : EVE character ID}';
    protected $description = 'Create or rotate the Windows combat-log uploader token for a character';

    public function handle(): int
    {
        if (! DB::getSchemaBuilder()->hasTable('cpt_treeds_ratting_upload_tokens')) {
            $this->error('Combat-log tables are missing. Run php artisan migrate --force first.');
            return self::FAILURE;
        }

        $characterId = (int) $this->argument('character');
        if ($characterId <= 0) {
            $this->error('A valid character ID is required.');
            return self::FAILURE;
        }

        $plainToken = Str::random(64);
        DB::table('cpt_treeds_ratting_upload_tokens')->updateOrInsert(
            ['character_id' => $characterId],
            ['token_hash' => hash('sha256', $plainToken), 'last_used_at' => null, 'created_at' => now(), 'updated_at' => now()]
        );

        $this->newLine();
        $this->info('Copy this token now. It is shown only once:');
        $this->line($plainToken);
        $this->warn('Keep it private. Running this command again rotates and invalidates the previous token.');

        return self::SUCCESS;
    }
}
