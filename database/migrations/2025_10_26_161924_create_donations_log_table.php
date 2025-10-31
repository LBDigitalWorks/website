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
        Schema::create('donations_log', function (Blueprint $table) {
            $table->id();
            $table->string('player_name', 64)->nullable();
            $table->integer('item_number')->nullable();
            $table->integer('quantity')->nullable();
            $table->integer('paid')->nullable();
            $table->string('status', 24)->nullable();
            $table->timestamp('claimed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations_log');
    }
};
