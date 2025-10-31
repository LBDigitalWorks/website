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
        Schema::table('vote_sites', function (Blueprint $table) {
            $table->string('url', 255)->after('name');
            $table->string('callback_secret', 255)->after('secret');
            $table->integer('reward_amount')->nullable()->after('cooldown_hours');
            $table->integer('sort_order')->default(0)->after('reward_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vote_sites', function (Blueprint $table) {
            $table->dropColumn(['url', 'callback_secret', 'reward_amount', 'sort_order']);
        });
    }
};
