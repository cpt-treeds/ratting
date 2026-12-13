@extends('web::layouts.grids.12')
@section('title', 'Ratting Characters')
@section('page_header', 'Characters')
@section('full')
<div class="box box-default"><div class="box-header with-border"><h3 class="box-title">Characters linked to your SeAT account</h3></div><div class="box-body table-responsive">
<table class="table table-striped"><thead><tr><th>Character</th><th>Character ID</th><th class="text-right">Bounty ISK</th><th class="text-right">NPC kills</th></tr></thead><tbody>
@forelse ($characters as $character)
<tr><td>{{ $character['name'] }}</td><td>{{ $character['character_id'] }}</td><td class="text-right">{{ number_format($character['bounty_isk']) }} ISK</td><td class="text-right">{{ number_format($character['npc_kills']) }}</td></tr>
@empty<tr><td colspan="4">No characters are linked to this SeAT account.</td></tr>@endforelse
</tbody></table></div></div>
@stop
