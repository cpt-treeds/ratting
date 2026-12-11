<?php
namespace CptTreeds\\SeATRatting\\Http\\Controllers;
use Carbon\\CarbonImmutable;
use Illuminate\\Routing\\Controller;
use Illuminate\\Support\\Facades\\DB;
class RattingDashboardController extends Controller {
    public function index() {
        $now = CarbonImmutable::now(config('app.timezone', 'UTC'));
        $day = $now->startOfDay()->utc();
        $month = $now->startOfMonth()->utc();
        $base = DB::table('ratting_events');
        $totals = [
            'today_isk' => (int)(clone $base)->where('event_type','bounty')->where('occurred_at','>=',$day)->sum('amount_isk'),
            'month_isk' => (int)(clone $base)->where('event_type','bounty')->where('occurred_at','>=',$month)->sum('amount_isk'),
            'lifetime_isk' => (int)(clone $base)->where('event_type','bounty')->sum('amount_isk'),
            'today_kills' => $this->killCounts($day),
            'month_kills' => $this->killCounts($month),
            'lifetime_kills' => $this->killCounts(null),
        ];
        $dailyIncome = DB::table('ratting_events')
            ->selectRaw('DATE(occurred_at) as day, SUM(amount_isk) as isk')
            ->where('event_type','bounty')->where('occurred_at','>=',$now->subDays(29)->startOfDay()->utc())
            ->groupBy('day')->orderBy('day')->get();
        return view('seat-ratting::dashboard', compact('totals','dailyIncome'));
    }
    private function killCounts($since): array {
        $query = DB::table('ratting_events')->where('event_type','npc_kill');
        if ($since) $query->where('occurred_at','>=',$since);
        $counts = $query->select('ship_class', DB::raw('COUNT(*) as total'))->groupBy('ship_class')->pluck('total','ship_class');
        return ['battleships'=>(int)($counts['battleship']??0),'dreadnoughts'=>(int)($counts['dreadnought']??0),'titans'=>(int)($counts['titan']??0)];
    }
}
