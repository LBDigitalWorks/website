<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StoreController extends Controller
{
    /**
     * Display the store page
     */
    public function index()
    {
        $products = Product::enabled()
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('store', [
            'products' => $products,
        ]);
    }

    /**
     * Get products as JSON (for AJAX filtering)
     */
    public function getProducts(Request $request)
    {
        $category = $request->query('category', 'all');

        $products = Product::enabled()
            ->category($category)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'category' => $product->category,
                    'price' => $product->price_cents,
                    'price_formatted' => $product->formatted_price,
                    'image' => $product->image_url ?? asset('images/products/default.png'),
                    'featured' => $product->featured,
                ];
            });

        return response()->json([
            'ok' => true,
            'products' => $products,
        ]);
    }

    /**
     * Validate a coupon code
     */
    public function validateCoupon(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
            'subtotal_cents' => ['required', 'integer', 'min:1'],
        ]);

        $code = strtoupper(trim($request->input('code')));
        $subtotalCents = $request->input('subtotal_cents');
        $subtotalDollars = $subtotalCents / 100;

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.',
            ], 404);
        }

        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is no longer valid.',
            ], 400);
        }

        if (!$coupon->canApplyToAmount($subtotalDollars)) {
            $minPurchase = $coupon->minimum_purchase;
            return response()->json([
                'success' => false,
                'message' => "Minimum purchase of \${$minPurchase} required for this coupon.",
            ], 400);
        }

        $discountCents = $coupon->calculateDiscountCents($subtotalCents);
        $newTotalCents = max(0, $subtotalCents - $discountCents);

        return response()->json([
            'success' => true,
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => $coupon->value,
                'description' => $coupon->description,
            ],
            'discount_cents' => $discountCents,
            'discount_formatted' => '$' . number_format($discountCents / 100, 2),
            'new_total_cents' => $newTotalCents,
            'new_total_formatted' => '$' . number_format($newTotalCents / 100, 2),
        ]);
    }

    /**
     * Process checkout - Create Stripe Checkout Session
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'ign' => ['required', 'string', 'max:16'],
            'items' => ['required', 'array', 'min:1'],
            'total_cents' => ['required', 'integer', 'min:1'],
            'coupon_code' => ['nullable', 'string'],
        ]);

        $ign = $request->input('ign');
        $items = $request->input('items');
        $totalCents = $request->input('total_cents');
        $couponCode = $request->input('coupon_code');

        // Calculate subtotal from items
        $subtotalCents = 0;

        foreach ($items as $item) {
            $subtotalCents += $item['price'] * $item['qty'];
        }

        // Handle coupon if provided
        $coupon = null;
        $discountCents = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', strtoupper(trim($couponCode)))->first();

            if (!$coupon || !$coupon->isValid() || !$coupon->canApplyToAmount($subtotalCents / 100)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired coupon code.',
                ], 400);
            }

            $discountCents = $coupon->calculateDiscountCents($subtotalCents);
        }

        $finalTotalCents = max(0, $subtotalCents - $discountCents);

        // Verify the total matches (allow small rounding differences)
        if (abs($finalTotalCents - $totalCents) > 1) {
            return response()->json([
                'success' => false,
                'message' => 'Price mismatch detected. Expected: ' . $finalTotalCents . ', Got: ' . $totalCents,
            ], 400);
        }

        // Build Stripe line items with adjusted prices if discount applied
        $lineItems = [];
        $discountMultiplier = $subtotalCents > 0 ? ($finalTotalCents / $subtotalCents) : 1;

        foreach ($items as $item) {
            // Apply discount proportionally to each item
            $adjustedPrice = $discountCents > 0
                ? (int) round($item['price'] * $discountMultiplier)
                : $item['price'];

            $lineItems[] = [
                'price_data' => [
                    'currency' => config('stripe.currency', 'usd'),
                    'product_data' => [
                        'name' => $item['name'],
                        'description' => $item['description'] ?? null,
                    ],
                    'unit_amount' => $adjustedPrice, // Discounted price in cents
                ],
                'quantity' => $item['qty'],
            ];
        }

        // Create the order first
        $order = Order::create([
            'user_id' => auth()->id(),
            'ign' => $ign,
            'items_json' => json_encode($items),
            'subtotal_cents' => $subtotalCents,
            'discount_cents' => $discountCents,
            'total_cents' => $finalTotalCents,
            'coupon_id' => $coupon ? $coupon->id : null,
            'status' => 'pending',
        ]);

        // Increment coupon usage if used
        if ($coupon) {
            $coupon->incrementUsage();
        }

        try {
            // Initialize Stripe
            Stripe::setApiKey(config('stripe.secret'));

            // Create Stripe Checkout Session
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('store.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('store.index'),
                'client_reference_id' => $order->id,
                'metadata' => [
                    'order_id' => $order->id,
                    'ign' => $ign,
                    'discount_cents' => $discountCents,
                    'coupon_code' => $coupon ? $coupon->code : null,
                ],
            ]);

            // Update order with Stripe session ID
            $order->update([
                'stripe_session_id' => $session->id,
            ]);

            return response()->json([
                'success' => true,
                'session_id' => $session->id,
                'checkout_url' => $session->url,
            ]);
        } catch (\Exception $e) {
            // Delete the order if Stripe session creation fails
            $order->delete();

            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('store.index')->with('error', 'Invalid session.');
        }

        try {
            Stripe::setApiKey(config('stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            // Find the order
            $order = Order::where('stripe_session_id', $sessionId)->first();

            if (!$order) {
                return redirect()->route('store.index')->with('error', 'Order not found.');
            }

            // Update order status if payment was successful
            if ($session->payment_status === 'paid' && $order->status === 'pending') {
                $order->update([
                    'status' => 'completed',
                    'stripe_payment_intent' => $session->payment_intent,
                ]);
            }

            return view('store-success', [
                'order' => $order,
                'session' => $session,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('store.index')->with('error', 'Failed to verify payment.');
        }
    }
}
