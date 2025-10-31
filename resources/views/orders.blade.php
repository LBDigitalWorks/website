<x-app-layout>
    <div class="page-header">
        <h1 class="page-title">My Orders</h1>
        <p class="page-subtitle">View your purchase history and pending orders</p>
    </div>

    <div class="orders-container">
        @if(session('success'))
            <div class="alert alert--success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert--error">
                {{ session('error') }}
            </div>
        @endif
        @if($orders->isEmpty())
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <h3>No Orders Yet</h3>
                <p>You haven't made any purchases yet.</p>
                <a href="{{ route('store.index') }}" class="btn btn--primary">Visit Store</a>
            </div>
        @else
            <div class="orders-list">
                @foreach($orders as $order)
                    <div class="order-card {{ $order->status }}">
                        <div class="order-card__header">
                            <div class="order-card__id">
                                <span class="order-label">Order</span>
                                <span class="order-number">#{{ $order->id }}</span>
                            </div>
                            <div class="order-card__status">
                                <span class="status-badge status-badge--{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="order-card__body">
                            <div class="order-info">
                                <div class="order-info-item">
                                    <span class="label">Character:</span>
                                    <span class="value">{{ $order->ign }}</span>
                                </div>
                                <div class="order-info-item">
                                    <span class="label">Date:</span>
                                    <span class="value">{{ $order->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                @if($order->coupon_id && $order->discount_cents > 0)
                                    <div class="order-info-item">
                                        <span class="label">💰 Coupon:</span>
                                        <span class="value" style="color: #48bb78; font-weight: 600;">
                                            {{ $order->coupon ? $order->coupon->code : 'APPLIED' }}
                                            (-${{ number_format($order->discount_cents / 100, 2) }})
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="order-items">
                                @php
                                    $items = json_decode($order->items_json, true);
                                @endphp
                                @foreach($items as $item)
                                    <div class="order-item">
                                        <span class="item-name">{{ $item['name'] }}</span>
                                        <span class="item-qty">×{{ $item['qty'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->discount_cents > 0)
                                <div class="order-pricing">
                                    <div class="pricing-row">
                                        <span>Subtotal:</span>
                                        <span>${{ number_format($order->subtotal_cents / 100, 2) }}</span>
                                    </div>
                                    <div class="pricing-row discount">
                                        <span>Discount:</span>
                                        <span>-${{ number_format($order->discount_cents / 100, 2) }}</span>
                                    </div>
                                </div>
                            @endif

                            <div class="order-total">
                                <span class="total-label">Total:</span>
                                <span class="total-value">${{ number_format($order->total_cents / 100, 2) }}</span>
                            </div>
                        </div>

                        <div class="order-card__footer">
                            @if($order->status === 'pending' && $order->stripe_session_id)
                                <form action="{{ route('orders.resume', $order) }}" method="POST" style="width: 100%;">
                                    @csrf
                                    <button type="submit" class="btn btn--primary btn--block">
                                        Complete Payment
                                    </button>
                                </form>
                            @elseif($order->status === 'completed')
                                <div class="completed-message">
                                    ✓ Items delivered to {{ $order->ign }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($orders->hasPages())
                <div class="pagination">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>

    <style>
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-top: 2rem;
        }

        .page-title {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 1.125rem;
        }

        .orders-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .alert--success {
            background: rgba(72, 187, 120, 0.1);
            border: 1px solid #48bb78;
            color: #48bb78;
        }

        .alert--error {
            background: rgba(229, 62, 62, 0.1);
            border: 1px solid #e53e3e;
            color: #e53e3e;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .empty-state svg {
            color: var(--muted);
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--muted);
            margin-bottom: 2rem;
        }

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .order-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            border-color: var(--brand);
            box-shadow: 0 8px 24px rgba(155, 92, 255, 0.15);
            transform: translateY(-2px);
        }

        .order-card.pending {
            border-left: 4px solid #ff9800;
        }

        .order-card.completed {
            border-left: 4px solid #48bb78;
        }

        .order-card.failed {
            border-left: 4px solid #e53e3e;
        }

        .order-card__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.05), transparent);
            border-bottom: 1px solid var(--border);
        }

        .order-card__id {
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .order-label {
            color: var(--muted);
            font-size: 0.875rem;
        }

        .order-number {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brand);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.813rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge--pending {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
        }

        .status-badge--completed {
            background: rgba(72, 187, 120, 0.15);
            color: #48bb78;
        }

        .status-badge--failed {
            background: rgba(229, 62, 62, 0.15);
            color: #e53e3e;
        }

        .order-card__body {
            padding: 1.5rem;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--panel-2);
            border-radius: 10px;
        }

        .order-info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .order-info-item .label {
            color: var(--muted);
            font-size: 0.813rem;
        }

        .order-info-item .value {
            color: var(--text);
            font-weight: 600;
            font-size: 1rem;
        }

        .order-items {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.938rem;
        }

        .order-item .item-name {
            color: var(--text);
            font-weight: 600;
        }

        .order-item .item-qty {
            color: var(--muted);
        }

        .order-pricing {
            padding: 1rem;
            background: var(--panel-2);
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .pricing-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            color: var(--text);
            font-size: 0.938rem;
        }

        .pricing-row.discount {
            color: #48bb78;
            font-weight: 600;
            border-top: 1px solid var(--border);
            padding-top: 0.75rem;
            margin-top: 0.5rem;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem;
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.1), rgba(155, 92, 255, 0.05));
            border: 2px solid var(--brand);
            border-radius: 12px;
        }

        .total-label {
            color: var(--text);
            font-weight: 700;
            font-size: 1.125rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .total-value {
            font-family: 'Cinzel', serif;
            color: var(--brand);
            font-weight: 700;
            font-size: 1.75rem;
        }

        .order-card__footer {
            padding: 1.5rem;
            background: var(--panel-2);
            border-top: 1px solid var(--border);
        }

        .completed-message {
            text-align: center;
            color: #48bb78;
            font-weight: 600;
            font-size: 1rem;
        }

        .btn--block {
            width: 100%;
            text-align: center;
        }

        .pagination {
            margin-top: 3rem;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .orders-container {
                padding: 0 1rem 2rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .order-card__header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .order-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-app-layout>
