<?php
namespace CptTreeds\\SeATRatting\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class RattingEvent extends Model {
    protected $table = 'ratting_events';
    protected $fillable = ['character_id','source','source_event_id','event_type','ship_class','amount_isk','occurred_at'];
    protected $casts = ['amount_isk' => 'integer', 'occurred_at' => 'immutable_datetime'];
}
