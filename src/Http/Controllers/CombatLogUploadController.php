<?php

namespace CptTreeds\SeATRatting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CombatLogUploadController extends Controller
{
    private const MAX_BYTES = 20 * 1024 * 1024;

    public function store(Request $request)
    {
        $token = $request->bearerToken();
        if (! $token || strlen($token) > 256) {
            return response()->json(['message' => 'A valid bearer token is required.'], Response::HTTP_UNAUTHORIZED);
        }

        $tokenRow = DB::table('cpt_treeds_ratting_upload_tokens')
            ->where('token_hash', hash('sha256', $token))->first();

        if (! $tokenRow) {
            return response()->json(['message' => 'Invalid upload token.'], Response::HTTP_UNAUTHORIZED);
        }

        $filename = (string) $request->header('X-Log-Filename', '');
        if ($filename === '' || ! Str::endsWith(strtolower($filename), '.txt') || strlen($filename) > 255) {
            return response()->json(['message' => 'X-Log-Filename must contain a .txt filename.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $contents = $request->getContent();
        if ($contents === '' || strlen($contents) > self::MAX_BYTES) {
            return response()->json(['message' => 'Log file is empty or exceeds the 20 MB limit.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $header = ltrim(substr($contents, 0, 512), "\xEF\xBB\xBF");
        if (! preg_match('/^\s*-{5,}\s*\R\s*Gamelog\b/i', $header)) {
            return response()->json(['message' => 'This does not look like an EVE Gamelog text file.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $fileHash = hash('sha256', $contents);
        $inserted = 0;
        $linesSeen = 0;

        foreach (preg_split('/\R/', $contents) as $line) {
            if (! preg_match('/^\[\s*(\d{4}\.\d{2}\.\d{2}\s+\d{2}:\d{2}:\d{2})\s*\]\s*\(combat\)\s*(.*)$/i', $line, $match)) {
                continue;
            }

            $plain = html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $plain = preg_replace('/\s+/', ' ', trim($plain));

            // Record outgoing combat observations only. This is deliberately NOT a kill detector.
            if (! preg_match('/^(?:[\d,]+\s+to\s+)(.+?)\s+-\s+(.+?)\s+-\s+(Hits|Grazes|Glances Off|Penetrates|Smashes|Wrecks|Tears|Punctures|Shatters|Obliterates)\s*$/i', $plain, $combat)) {
                continue;
            }

            try {
                $occurredAt = \Carbon\CarbonImmutable::createFromFormat('Y.m.d H:i:s', $match[1], 'UTC');
            } catch (\Throwable $exception) {
                continue;
            }

            if (! $occurredAt) {
                continue;
            }

            $target = trim($combat[1]);
            if ($target === '' || strlen($target) > 191) {
                continue;
            }

            $lineHash = hash('sha256', $match[1] . '|' . $plain);
            $linesSeen++;
            $inserted += DB::table('cpt_treeds_ratting_combat_observations')->insertOrIgnore([
                'character_id' => $tokenRow->character_id,
                'occurred_at' => $occurredAt->toDateTimeString(),
                'target_name' => $target,
                'weapon' => trim($combat[2]),
                'quality' => strtolower($combat[3]),
                'damage' => (int) str_replace(',', '', strtok($plain, ' to')),
                'line_hash' => $lineHash,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('cpt_treeds_ratting_upload_tokens')->where('id', $tokenRow->id)->update(['last_used_at' => now(), 'updated_at' => now()]);

        return response()->json([
            'status' => 'accepted',
            'character_id' => (int) $tokenRow->character_id,
            'file_sha256' => $fileHash,
            'combat_observations_new' => $inserted,
            'combat_lines_seen' => $linesSeen,
            'kills_recorded' => 0,
            'note' => 'Combat observations are stored for analysis. No NPC kills are inferred from damage or Wrecks messages.',
        ]);
    }
}
