<?php
/**
 * @version 0.1.0
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cpt_treeds_ratting_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('character_id')->index();
            $table->string('source', 32);
            $table->string('source_event_id', 191);
            $table->string('event_type', 24)->index();
            $table->string('ship_class', 24)->nullable()->index();
            $table->unsignedBigInteger('amount_isk')->default(0);
            $table->timestamp('occurred_at')->index();
            $table->timestamps();

            $table->unique(['source', 'source_event_id'], 'cpt_treeds_ratting_source_event_unique');
            $table->index(['character_id', 'occurred_at'], 'cpt_treeds_ratting_character_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cpt_treeds_ratting_events');
    }
};
