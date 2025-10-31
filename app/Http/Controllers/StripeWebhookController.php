<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPayout;
use App\Models\PayoutRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Transfer;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    /**
     * Handle Stripe webhook events
     */
    public function handleWebhook(Request $request)
    {
        Stripe::setApiKey(config('stripe.secret'));

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            Log::error('Stripe webhook invalid payload: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (SignatureVerificationException $e) {
            // Invalid signature
            Log::error('Stripe webhook invalid signature: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handleCheckoutSessionCompleted($event->data->object);
                break;

            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;

            case 'charge.refunded':
                $this->handleChargeRefunded($event->data->object);
                break;

            case 'charge.dispute.created':
                $this->handleDisputeCreated($event->data->object);
                break;

            default:
                Log::info('Received unknown Stripe event type: ' . $event->type);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Handle checkout.session.completed event
     */
    protected function handleCheckoutSessionCompleted($session)
    {
        $order = Order::where('stripe_session_id', $session->id)->first();

        if (!$order) {
            Log::error('Order not found for session: ' . $session->id);
            return;
        }

        // Update order with payment details
        $order->update([
            'stripe_payment_intent' => $session->payment_intent,
            'stripe_customer_id' => $session->customer,
        ]);

        // If payment is already paid, mark as completed
        if ($session->payment_status === 'paid') {
            $order->update(['status' => 'completed']);
            Log::info('Order ' . $order->id . ' marked as completed via webhook');
        }
    }

    /**
     * Handle payment_intent.succeeded event
     */
    protected function handlePaymentIntentSucceeded($paymentIntent)
    {
        $order = Order::where('stripe_payment_intent', $paymentIntent->id)->first();

        if (!$order) {
            Log::warning('Order not found for payment intent: ' . $paymentIntent->id);
            return;
        }

        $order->update(['status' => 'completed']);
        Log::info('Order ' . $order->id . ' payment succeeded');

        // Process payouts to all recipients
        $this->processPayouts($order, $paymentIntent);
    }

    /**
     * Process payouts to all active recipients using Stripe Connect
     */
    protected function processPayouts(Order $order, $paymentIntent)
    {
        // Get all active recipients
        $recipients = PayoutRecipient::getActiveRecipients();

        if ($recipients->isEmpty()) {
            Log::warning('No active payout recipients found for order ' . $order->id);
            return;
        }

        // Validate that percentages add up to 100%
        if (!PayoutRecipient::validateTotalPercentage()) {
            Log::error('Payout percentages do not total 100% for order ' . $order->id);
            return;
        }

        $totalCents = $order->total_cents;

        foreach ($recipients as $recipient) {
            $payoutAmount = $recipient->calculatePayout($totalCents);

            // Create payout record
            $orderPayout = OrderPayout::create([
                'order_id' => $order->id,
                'payout_recipient_id' => $recipient->id,
                'amount_cents' => $payoutAmount,
                'percentage_used' => $recipient->percentage,
                'status' => 'processing',
            ]);

            try {
                // Create Stripe Transfer to the connected account
                $transfer = Transfer::create([
                    'amount' => $payoutAmount,
                    'currency' => 'usd',
                    'destination' => $recipient->stripe_account_id,
                    'source_transaction' => $paymentIntent->latest_charge ?? null,
                    'description' => "Payout for order #{$order->id} - {$recipient->name}",
                    'metadata' => [
                        'order_id' => $order->id,
                        'recipient_id' => $recipient->id,
                        'percentage' => $recipient->percentage,
                    ],
                ]);

                // Mark payout as completed
                $orderPayout->markCompleted($transfer->id);

                Log::info("Transfer completed for order {$order->id} to {$recipient->name}: $" . ($payoutAmount / 100));
            } catch (\Exception $e) {
                // Mark payout as failed
                $orderPayout->markFailed($e->getMessage());

                Log::error("Transfer failed for order {$order->id} to {$recipient->name}: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle payment_intent.payment_failed event
     */
    protected function handlePaymentIntentFailed($paymentIntent)
    {
        $order = Order::where('stripe_payment_intent', $paymentIntent->id)->first();

        if (!$order) {
            Log::warning('Order not found for failed payment intent: ' . $paymentIntent->id);
            return;
        }

        $order->update(['status' => 'failed']);
        Log::info('Order ' . $order->id . ' payment failed');
    }

    /**
     * Handle charge.refunded event
     */
    protected function handleChargeRefunded($charge)
    {
        $order = Order::where('stripe_payment_intent', $charge->payment_intent)->first();

        if (!$order) {
            Log::warning('Order not found for refunded charge: ' . $charge->id);
            return;
        }

        $order->update(['status' => 'refunded']);
        Log::info('Order ' . $order->id . ' refunded. Amount: $' . ($charge->amount_refunded / 100));

        // TODO: Notify game server to revoke items if already delivered
        // TODO: Send refund confirmation email to customer
    }

    /**
     * Handle charge.dispute.created event
     */
    protected function handleDisputeCreated($dispute)
    {
        $order = Order::where('stripe_payment_intent', $dispute->payment_intent)->first();

        if (!$order) {
            Log::warning('Order not found for disputed charge: ' . $dispute->charge);
            return;
        }

        $order->update(['status' => 'disputed']);
        Log::warning('Order ' . $order->id . ' disputed. Reason: ' . $dispute->reason);

        // TODO: Send alert to admin
        // TODO: Flag for manual review
    }
}
