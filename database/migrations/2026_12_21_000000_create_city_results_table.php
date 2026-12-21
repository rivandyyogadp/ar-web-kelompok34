<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('city_results', function (Blueprint $table) {
            $table->id();
            $table->string('request_id', 64)->unique();
            $table->string('forum_name', 60)->nullable();
            $table->string('card1', 80);
            $table->string('card2', 80);
            $table->string('card3', 80);
            $table->string('city_code', 80)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('city_results');
    }
};
