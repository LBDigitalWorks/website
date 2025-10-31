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
        Schema::create('payout_recipients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Recipient name (e.g., "John Doe")
            $table->string('email')->unique(); // Email for notifications
            $table->decimal('percentage', 5, 2); // Percentage split (e.g., 30.00 for 30%)
            $table->string('stripe_account_id')->unique(); // Stripe Connect account ID (required for payouts)
            $table->boolean('active')->default(true); // Enable/disable recipient
            $table->text('notes')->nullable(); // Internal notes about recipient
            $table->timestamps();

            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payout_recipients');
    }
};
