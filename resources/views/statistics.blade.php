@extends('web::layouts.grids.12')
@section('title', 'Ratting Statistics')
@section('page_header', 'Ratting Statistieken')
@section('full')
<div class="row">
    <div class="col-md-6"><div class="info-box"><span class="info-box-icon bg-green"><i class="fas fa-coins"></i></span><div class="info-box-content"><span class="info-box-text">Lifetime bounty</span><span class="info-box-number">{{ number_format($totals['bounty_isk']) }} ISK</span></div></div></div>
    <div class="col-md-6"><div class="info-box"><span class="info-box-icon bg-blue"><i class="fas fa-crosshairs"></i></span><div class="info-box-content"><span class="info-box-text">Recorded NPC kills</span><span class="info-box-number">{{ number_format($totals['npc_kills']) }}</span></div></div></div>
</div>
<div class="box box-default"><div class="box-header with-border"><h3 class="box-title">Daily bounty income (last 30 days, UTC)</h3></div><div class="box-body table-responsive">
<table class="table table-striped"><thead><tr><th>Date</th><th class="text-right">Bounty ISK</th></tr></thead><tbody>
@forelse ($dailyIncome as $day)<tr><td>{{ $day->day }}</td><td class="text-right">{{ number_format((int) $day->isk) }} ISK</td></tr>
@empty<tr><td colspan="2">No bounty data recorded yet.</td></tr>@endforelse
</tbody></table></div></div>
@stop
