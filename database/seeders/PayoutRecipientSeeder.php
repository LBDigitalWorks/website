<?php

namespace Database\Seeders;

use App\Models\PayoutRecipient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PayoutRecipientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeds 4 payout recipients with split: 30%, 30%, 20%, 20%
     *
     * IMPORTANT: You must replace the stripe_account_id values with actual
     * Stripe Connect account IDs from your Stripe dashboard after onboarding
     * each recipient through Stripe Connect.
     */
    public function run(): void
    {
        $recipients = [
            [
                'name' => 'Recipient 1',
                'email' => 'recipient1@example.com',
                'percentage' => 30.00,
                'stripe_account_id' => 'acct_REPLACE_WITH_ACTUAL_ID_1', // TODO: Replace with real Stripe Connect account
                'active' => true,
                'notes' => 'Primary recipient - 30% split',
            ],
            [
                'name' => 'Recipient 2',
                'email' => 'recipient2@example.com',
                'percentage' => 30.00,
                'stripe_account_id' => 'acct_REPLACE_WITH_ACTUAL_ID_2', // TODO: Replace with real Stripe Connect account
                'active' => true,
                'notes' => 'Secondary recipient - 30% split',
            ],
            [
                'name' => 'Recipient 3',
                'email' => 'recipient3@example.com',
                'percentage' => 20.00,
                'stripe_account_id' => 'acct_REPLACE_WITH_ACTUAL_ID_3', // TODO: Replace with real Stripe Connect account
                'active' => true,
                'notes' => 'Third recipient - 20% split',
            ],
            [
                'name' => 'Recipient 4',
                'email' => 'recipient4@example.com',
                'percentage' => 20.00,
                'stripe_account_id' => 'acct_REPLACE_WITH_ACTUAL_ID_4', // TODO: Replace with real Stripe Connect account
                'active' => true,
                'notes' => 'Fourth recipient - 20% split',
            ],
        ];

        foreach ($recipients as $recipient) {
            PayoutRecipient::create($recipient);
        }

        $this->command->info('Created 4 payout recipients with splits: 30%, 30%, 20%, 20%');
        $this->command->warn('IMPORTANT: Update stripe_account_id values with real Stripe Connect accounts!');
    }
}
