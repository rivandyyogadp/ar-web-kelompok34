<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roulette_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('public_id', 16)->unique();   // id yang dipakai Unity
            $table->string('forum_name', 60);
            $table->timestamps();
        });

        Schema::create('roulette_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roulette_session_id')->constrained('roulette_sessions')->cascadeOnDelete();
            $table->unsignedTinyInteger('slot');          // 1..4
            $table->string('name', 30);
            $table->string('role_id', 20)->nullable();    // merchant | folk | verdant | sovereign
            $table->string('request_id', 100)->nullable();
            $table->float('rotation')->nullable();
            $table->timestamps();

            $table->unique(['roulette_session_id', 'slot']);
            $table->unique(['roulette_session_id', 'request_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roulette_players');
        Schema::dropIfExists('roulette_sessions');
    }
};
