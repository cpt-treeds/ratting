<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cpt_treeds_ratting_upload_tokens', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('character_id')->unique();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('cpt_treeds_ratting_combat_observations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('character_id')->index();
            $table->timestamp('occurred_at')->index();
            $table->string('target_name', 191)->index();
            $table->string('weapon', 191)->nullable();
            $table->string('quality', 32)->nullable();
            $table->unsignedInteger('damage')->nullable();
            $table->char('line_hash', 64);
            $table->timestamps();
            $table->unique(['character_id', 'line_hash'], 'ratting_combat_character_line_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cpt_treeds_ratting_combat_observations');
        Schema::dropIfExists('cpt_treeds_ratting_upload_tokens');
    }
};
