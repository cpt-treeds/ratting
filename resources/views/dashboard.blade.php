@extends('web::layouts.grids.12')
@section('title', 'Ratting')
@section('page_header', 'Ratting Tracker')
@section('full')
<div class="row">
@foreach ([['Today',$totals['today_isk']],['This month',$totals['month_isk']],['Lifetime',$totals['lifetime_isk']]] as [$label,$amount])
<div class="col-md-4"><div class="info-box"><span class="info-box-icon bg-green"><i class="fas fa-coins"></i></span><div class="info-box-content"><span class="info-box-text">{{ $label }} bounty</span><span class="info-box-number">{{ number_format($amount) }} ISK</span></div></div></div>
@endforeach
</div>
<div class="row">
@foreach ([['Battleships','battleships'],['Dreadnoughts','dreadnoughts'],['Titans','titans']] as [$label,$key])
<div class="col-md-4"><div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">{{ $label }}</h3></div><div class="box-body"><p>Today: <strong>{{ $totals['today_kills'][$key] }}</strong></p><p>This month: <strong>{{ $totals['month_kills'][$key] }}</strong></p><p>Lifetime: <strong>{{ $totals['lifetime_kills'][$key] }}</strong></p></div></div></div>
@endforeach
</div>
<div class="box box-default"><div class="box-header with-border"><h3 class="box-title">Daily bounty income (last 30 days)</h3></div><div class="box-body table-responsive">
<table class="table table-striped"><thead><tr><th>Date (UTC)</th><th class="text-right">Bounty ISK</th></tr></thead><tbody>
@forelse ($dailyIncome as $day)<tr><td>{{ $day->day }}</td><td class="text-right">{{ number_format((int)$day->isk) }}</td></tr>
@empty<tr><td colspan="2">No bounty data recorded yet.</td></tr>@endforelse
</tbody></table></div></div>
<div class="alert alert-info">NPC ship totals require a verified NPC-kill event source. ESI wallet bounty entries alone cannot identify which NPC ship classes were destroyed.</div>
@stop
