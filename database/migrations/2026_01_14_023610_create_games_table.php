<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('games', function (Blueprint $table) {
        $table->id(); // Auto-incremental
        $table->string('game_number', 50)->nullable();
        $table->integer('league_id');
        $table->integer('category_id');
        $table->date('game_date');
        $table->time('game_time')->nullable();
        $table->string('field', 255)->nullable();
        $table->integer('home_team_id');
        $table->integer('visitor_team_id');
        $table->integer('user_id')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
