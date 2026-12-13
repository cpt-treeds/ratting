@extends('web::layouts.grids.12')
@section('title', 'Ratting History')
@section('page_header', 'Geschiedenis')
@section('full')
<div class="box box-default"><div class="box-header with-border"><h3 class="box-title">Latest 100 recorded ratting events</h3></div><div class="box-body table-responsive">
<table class="table table-striped"><thead><tr><th>Date (UTC)</th><th>Character</th><th>Type</th><th>Ship class</th><th class="text-right">Amount</th><th>Source</th></tr></thead><tbody>
@forelse ($events as $event)
<tr><td>{{ $event->occurred_at }}</td><td>{{ $event->character_name }}</td><td>{{ $event->event_type }}</td><td>{{ $event->ship_class ?: '—' }}</td><td class="text-right">{{ $event->event_type === 'bounty' ? number_format((int) $event->amount_isk) . ' ISK' : '—' }}</td><td>{{ $event->source }}</td></tr>
@empty<tr><td colspan="6">No ratting events recorded yet.</td></tr>@endforelse
</tbody></table></div></div>
@stop
