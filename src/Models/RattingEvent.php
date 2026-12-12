<?php
/**
 * @version 0.1.0
 */

namespace CptTreeds\SeATRatting\Models;

use Seat\Services\Models\ExtensibleModel;

class RattingEvent extends ExtensibleModel
{
    protected $table = 'cpt_treeds_ratting_events';

    protected $fillable = [
        'character_id',
        'source',
        'source_event_id',
        'event_type',
        'ship_class',
        'amount_isk',
        'occurred_at',
    ];

    protected $casts = [
        'amount_isk' => 'integer',
        'occurred_at' => 'immutable_datetime',
    ];
}
