<x-app-layout>
    <section class="hero" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
        <div class="container" style="max-width: 800px; text-align: center;">
            <div style="margin-bottom: 2rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #10b981; margin: 0 auto;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>

            <h1 class="gradient-text" style="font-size: 3rem; margin-bottom: 1rem;">Payment Successful!</h1>

            <p class="lead" style="font-size: 1.25rem; margin-bottom: 2rem; color: var(--muted); text-align: center; margin-left: auto; margin-right: auto;">
                Thank you for your purchase. Your order has been received and will be processed shortly.
            </p>

            <div class="card" style="max-width: 600px; margin: 2rem auto; text-align: left;">
                <div class="card__header">
                    <h3 class="h4">Order Details</h3>
                </div>

                <div style="padding: 1.5rem;">
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(139, 92, 246, 0.1);">
                            <span style="color: var(--muted);">Order ID:</span>
                            <span style="font-weight: 600;">#{{ $order->id }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(139, 92, 246, 0.1);">
                            <span style="color: var(--muted);">In-Game Name:</span>
                            <span style="font-weight: 600;">{{ $order->ign }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(139, 92, 246, 0.1);">
                            <span style="color: var(--muted);">Total Amount:</span>
                            <span style="font-weight: 600; font-size: 1.25rem; color: #a78bfa;">${{ number_format($order->total_cents / 100, 2) }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(139, 92, 246, 0.1);">
                            <span style="color: var(--muted);">Status:</span>
                            <span style="font-weight: 600; color: #10b981;">
                                @if($order->status === 'completed')
                                    ✓ Completed
                                @elseif($order->status === 'pending')
                                    ⏳ Processing
                                @else
                                    {{ ucfirst($order->status) }}
                                @endif
                            </span>
                        </div>

                        <div style="padding: 0.75rem 0;">
                            <span style="color: var(--muted); display: block; margin-bottom: 0.5rem;">Items Purchased:</span>
                            <div style="background: rgba(139, 92, 246, 0.05); padding: 1rem; border-radius: 8px;">
                                @foreach($order->items as $item)
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <span>{{ $item['name'] }} x{{ $item['qty'] }}</span>
                                        <span style="color: var(--muted);">${{ number_format($item['price'] * $item['qty'] / 100, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('store.index') }}" class="btn btn--ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Back to Store
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn--primary">
                    View Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 0.5rem;">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 8px;">
                <p style="margin: 0; color: var(--muted); font-size: 0.95rem;">
                    <strong style="color: #60a5fa;">Important:</strong> Your items will be delivered to your in-game character <strong>{{ $order->ign }}</strong> shortly.
                    Please make sure you're logged in to receive your items. If you don't receive them within 24 hours, please contact support.
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
