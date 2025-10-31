<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('highscores', function (Blueprint $table) {
            $table->id();
            $table->string('username', 128)->unique();
            $table->string('mode', 32)->default('normal'); // normal, ironman, hardcore, etc.
            $table->bigInteger('total_xp')->default(0);
            $table->integer('total_level')->default(0);
            $table->integer('combat_level')->default(3);

            // Skills (experience)
            $table->bigInteger('attack_xp')->default(0);
            $table->bigInteger('defence_xp')->default(0);
            $table->bigInteger('strength_xp')->default(0);
            $table->bigInteger('hitpoints_xp')->default(1154); // Level 10 start
            $table->bigInteger('ranged_xp')->default(0);
            $table->bigInteger('prayer_xp')->default(0);
            $table->bigInteger('magic_xp')->default(0);
            $table->bigInteger('cooking_xp')->default(0);
            $table->bigInteger('woodcutting_xp')->default(0);
            $table->bigInteger('fletching_xp')->default(0);
            $table->bigInteger('fishing_xp')->default(0);
            $table->bigInteger('firemaking_xp')->default(0);
            $table->bigInteger('crafting_xp')->default(0);
            $table->bigInteger('smithing_xp')->default(0);
            $table->bigInteger('mining_xp')->default(0);
            $table->bigInteger('herblore_xp')->default(0);
            $table->bigInteger('agility_xp')->default(0);
            $table->bigInteger('thieving_xp')->default(0);
            $table->bigInteger('slayer_xp')->default(0);
            $table->bigInteger('farming_xp')->default(0);
            $table->bigInteger('runecraft_xp')->default(0);
            $table->bigInteger('hunter_xp')->default(0);
            $table->bigInteger('construction_xp')->default(0);

            $table->timestamps();

            $table->index('total_xp');
            $table->index('mode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('highscores');
    }
};
