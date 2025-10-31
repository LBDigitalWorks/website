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
        Schema::create('vote_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('token', 32)->unique();
            $table->string('username', 16);
            $table->string('ip_address', 64);
            $table->integer('created_at');
            $table->integer('expires_at');

            $table->index('token');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_sessions');
    }
};
