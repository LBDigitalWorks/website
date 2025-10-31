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
        Schema::create('order_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('payout_recipient_id')->constrained()->onDelete('cascade');
            $table->integer('amount_cents'); // Amount in cents for this recipient
            $table->decimal('percentage_used', 5, 2); // Percentage at time of payout (for audit trail)
            $table->string('stripe_transfer_id')->nullable(); // Stripe Transfer ID
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->text('error_message')->nullable(); // Error details if transfer fails
            $table->timestamp('transferred_at')->nullable(); // When the transfer completed
            $table->timestamps();

            $table->index(['order_id', 'payout_recipient_id']);
            $table->index('status');
            $table->index('stripe_transfer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_payouts');
    }
};
