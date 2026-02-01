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
    Schema::create('categories', function (Blueprint $table) {
        $table->id(); // Auto-incremental
        $table->integer('league_id');
        $table->string('name', 50);
        $table->integer('age_min')->nullable();
        $table->integer('age_max')->nullable();
        $table->integer('innings_standard')->default(7);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
