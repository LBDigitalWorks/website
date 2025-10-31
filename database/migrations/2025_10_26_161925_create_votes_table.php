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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->string('username', 16);
            $table->integer('site_id')->default(0);
            $table->integer('voted_on')->default(0);
            $table->string('ip_address', 64)->default('');
            $table->boolean('claimed')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['username', 'claimed']);
            $table->index('voted_on');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
