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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('player_name', 64);
            $table->integer('item_number');
            $table->integer('quantity')->default(1);
            $table->integer('paid')->default(0);
            $table->string('status', 24);
            $table->boolean('claimed')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['player_name', 'claimed']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
