<?php
/**
 * @version 0.1.0
 */

namespace CptTreeds\SeATRatting\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class RattingDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $characterIds = $user->characters->pluck('character_id')->unique()->values();

        $now = CarbonImmutable::now(config('app.timezone', 'UTC'));
        $day = $now->startOfDay()->utc();
        $month = $now->startOfMonth()->utc();
        $base = DB::table('cpt_treeds_ratting_events')->whereIn('character_id', $characterIds);

        $totals = [
            'today_isk' => (int) (clone $base)->where('event_type', 'bounty')->where('occurred_at', '>=', $day)->sum('amount_isk'),
            'month_isk' => (int) (clone $base)->where('event_type', 'bounty')->where('occurred_at', '>=', $month)->sum('amount_isk'),
            'lifetime_isk' => (int) (clone $base)->where('event_type', 'bounty')->sum('amount_isk'),
            'today_kills' => $this->killCounts($characterIds, $day),
            'month_kills' => $this->killCounts($characterIds, $month),
            'lifetime_kills' => $this->killCounts($characterIds),
        ];

        $perCharacter = DB::table('cpt_treeds_ratting_events')
            ->select('character_id')
            ->selectRaw("SUM(CASE WHEN event_type = 'bounty' AND occurred_at >= ? THEN amount_isk ELSE 0 END) as today_isk", [$day])
            ->selectRaw("SUM(CASE WHEN event_type = 'bounty' AND occurred_at >= ? THEN amount_isk ELSE 0 END) as month_isk", [$month])
            ->selectRaw("SUM(CASE WHEN event_type = 'bounty' THEN amount_isk ELSE 0 END) as lifetime_isk")
            ->whereIn('character_id', $characterIds)
            ->groupBy('character_id')
            ->get()
            ->keyBy('character_id');

        $characters = $user->characters->map(function ($character) use ($perCharacter) {
            $stats = $perCharacter->get($character->character_id);
            return [
                'character_id' => $character->character_id,
                'name' => $character->name,
                'today_isk' => (int) ($stats->today_isk ?? 0),
                'month_isk' => (int) ($stats->month_isk ?? 0),
                'lifetime_isk' => (int) ($stats->lifetime_isk ?? 0),
            ];
        });

        $dailyIncome = DB::table('cpt_treeds_ratting_events')
            ->selectRaw('DATE(occurred_at) as day, SUM(amount_isk) as isk')
            ->whereIn('character_id', $characterIds)
            ->where('event_type', 'bounty')
            ->where('occurred_at', '>=', $now->subDays(29)->startOfDay()->utc())
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('seat-ratting::dashboard', compact('totals', 'dailyIncome', 'characters'));
    }

    private function killCounts($characterIds, $since = null): array
    {
        $query = DB::table('cpt_treeds_ratting_events')
            ->whereIn('character_id', $characterIds)
            ->where('event_type', 'npc_kill');

        if ($since) {
            $query->where('occurred_at', '>=', $since);
        }

        $counts = $query->select('ship_class')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('ship_class')
            ->pluck('total', 'ship_class');

        return [
            'battleships' => (int) ($counts['battleship'] ?? 0),
            'dreadnoughts' => (int) ($counts['dreadnought'] ?? 0),
            'titans' => (int) ($counts['titan'] ?? 0),
        ];
    }
}
