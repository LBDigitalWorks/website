<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class OrderController extends Controller
{
    /**
     * Display user orders
     */
    public function index()
    {
        $orders = Order::with('coupon')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders', compact('orders'));
    }

    /**
     * Resume a pending order
     */
    public function resume(Order $order)
    {
        // Verify order belongs to user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Only allow resuming pending orders
        if ($order->status !== 'pending' || !$order->stripe_session_id) {
            return redirect()->route('orders.index')->with('error', 'This order cannot be resumed.');
        }

        try {
            // Initialize Stripe
            Stripe::setApiKey(config('stripe.secret'));

            // Retrieve the existing session
            $session = StripeSession::retrieve($order->stripe_session_id);

            // Check if session is still valid
            if ($session->status === 'complete') {
                $order->update(['status' => 'completed']);
                return redirect()->route('orders.index')->with('success', 'Order already completed!');
            }

            if ($session->status === 'expired') {
                return redirect()->route('orders.index')->with('error', 'Payment session expired. Please create a new order.');
            }

            // Redirect to Stripe checkout
            return redirect($session->url);
        } catch (\Exception $e) {
            return redirect()->route('orders.index')->with('error', 'Failed to resume order.');
        }
    }
}
