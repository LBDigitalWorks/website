<x-admin-layout>
    <x-slot name="pageTitle">Orders</x-slot>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>IGN</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->ign }}</td>
                        <td>
                            <button onclick="viewItems({{ $order->id }})" class="admin-link">
                                View Items
                            </button>
                        </td>
                        <td>${{ number_format($order->total_cents / 100, 2) }}</td>
                        <td>
                            <span class="admin-status-badge
                                @if($order->status === 'completed') admin-status-badge--success
                                @elseif($order->status === 'pending') admin-status-badge--warning
                                @else admin-status-badge--error
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at ? $order->created_at->format('M d, Y H:i') : 'N/A' }}</td>
                        <td>
                            <button onclick="viewOrder({{ $order->id }})" class="admin-btn-icon" title="View Details">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="admin-table-empty">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="admin-pagination">
            {{ $orders->links() }}
        </div>
    @endif

    <!-- Order Details Modal -->
    <div id="orderModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal()"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Order Details</h3>
                <button onclick="closeModal()" class="admin-modal__close">&times;</button>
            </div>
            <div class="admin-modal__body" id="orderDetails">
                <!-- Details will be loaded here -->
            </div>
            <div class="admin-modal__footer">
                <button onclick="closeModal()" class="btn btn--ghost">Close</button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const orders = @json($orders->items());

        function viewOrder(id) {
            const order = orders.find(o => o.id === id);
            if (!order) return;

            const items = JSON.parse(order.items_json);
            let itemsHtml = '<div class="order-items-list">';

            items.forEach(item => {
                const itemTotal = (item.price * item.qty) / 100;
                itemsHtml += `
                    <div class="order-item">
                        <div class="order-item__info">
                            <div class="order-item__name">${item.name}</div>
                            <div class="order-item__meta">$${(item.price / 100).toFixed(2)} × ${item.qty}</div>
                        </div>
                        <div class="order-item__total">$${itemTotal.toFixed(2)}</div>
                    </div>
                `;
            });
            itemsHtml += '</div>';

            // Build coupon section if coupon was used
            let couponHtml = '';
            if (order.coupon_id && order.discount_cents > 0) {
                const subtotal = (order.subtotal_cents / 100).toFixed(2);
                const discount = (order.discount_cents / 100).toFixed(2);
                couponHtml = `
                    <div class="order-detail-group coupon-used">
                        <div class="order-detail-label">💰 Coupon Applied</div>
                        <div class="order-detail-value" style="color: #48bb78;">
                            ${order.coupon ? order.coupon.code : 'COUPON'} - Saved $${discount}
                        </div>
                    </div>
                `;
            }

            const detailsHtml = `
                <div class="order-detail-group">
                    <div class="order-detail-label">Order ID</div>
                    <div class="order-detail-value">#${order.id}</div>
                </div>
                <div class="order-detail-group">
                    <div class="order-detail-label">IGN</div>
                    <div class="order-detail-value">${order.ign}</div>
                </div>
                <div class="order-detail-group">
                    <div class="order-detail-label">Status</div>
                    <div class="order-detail-value">
                        <span class="admin-status-badge ${order.status === 'completed' ? 'admin-status-badge--success' : order.status === 'pending' ? 'admin-status-badge--warning' : 'admin-status-badge--error'}">
                            ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                        </span>
                    </div>
                </div>
                ${couponHtml}
                <div class="order-detail-group">
                    <div class="order-detail-label">Items</div>
                </div>
                ${itemsHtml}
                ${order.discount_cents > 0 ? `
                    <div class="order-subtotal-section">
                        <div class="order-subtotal-row">
                            <span>Subtotal:</span>
                            <span>$${(order.subtotal_cents / 100).toFixed(2)}</span>
                        </div>
                        <div class="order-discount-row">
                            <span>Discount:</span>
                            <span>-$${(order.discount_cents / 100).toFixed(2)}</span>
                        </div>
                    </div>
                ` : ''}
                <div class="order-total-section">
                    <div class="order-total-label">Total</div>
                    <div class="order-total-value">$${(order.total_cents / 100).toFixed(2)}</div>
                </div>
            `;

            document.getElementById('orderDetails').innerHTML = detailsHtml;
            document.getElementById('orderModal').style.display = 'flex';
        }

        function viewItems(id) {
            viewOrder(id);
        }

        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .admin-pagination {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
        }

        /* Modal */
        .admin-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .admin-modal__overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
        }

        .admin-modal__content {
            position: relative;
            z-index: 1;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                        0 0 0 1px rgba(155, 92, 255, 0.2);
        }

        .admin-modal__header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.05), transparent);
        }

        .admin-modal__title {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0;
            color: var(--text);
        }

        .admin-modal__close {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel-2);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 1.5rem;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .admin-modal__close:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: white;
            transform: rotate(90deg);
        }

        .admin-modal__body {
            padding: 1.5rem;
        }

        .admin-modal__footer {
            padding: 1.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            background: linear-gradient(135deg, transparent, rgba(155, 92, 255, 0.02));
        }

        .order-detail-group {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .order-detail-group.coupon-used {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(72, 187, 120, 0.05));
            border-color: #48bb78;
        }

        .order-subtotal-section {
            padding: 1rem 1.25rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .order-subtotal-row,
        .order-discount-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            font-size: 1rem;
            color: var(--text);
        }

        .order-discount-row {
            color: #48bb78;
            font-weight: 600;
            border-top: 1px solid var(--border);
            padding-top: 0.75rem;
            margin-top: 0.5rem;
        }

        .order-detail-label {
            color: var(--brand);
            font-size: 0.75rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .order-detail-value {
            color: var(--text);
            font-weight: 600;
            font-size: 1.125rem;
        }

        .order-items-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
            margin-bottom: 1.5rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .order-item:hover {
            border-color: var(--brand);
            background: rgba(155, 92, 255, 0.05);
            transform: translateX(4px);
        }

        .order-item__name {
            color: var(--text);
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .order-item__meta {
            color: var(--muted);
            font-size: 0.813rem;
        }

        .order-item__total {
            color: var(--brand);
            font-weight: 700;
            font-size: 1.25rem;
            font-family: 'Cinzel', serif;
        }

        .order-total-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.1), rgba(155, 92, 255, 0.05));
            border: 2px solid var(--brand);
            border-radius: 12px;
            margin-top: 1.5rem;
            box-shadow: 0 4px 12px rgba(155, 92, 255, 0.2);
        }

        .order-total-label {
            color: var(--text);
            font-weight: 700;
            font-size: 1.125rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .order-total-value {
            color: var(--brand);
            font-weight: 700;
            font-size: 1.75rem;
            font-family: 'Cinzel', serif;
        }

        .admin-status-badge--warning {
            background: linear-gradient(135deg, rgba(255, 152, 0, 0.15), rgba(255, 152, 0, 0.05));
            border-color: #ff9800;
            color: #ff9800;
        }

        /* Custom scrollbar for modal */
        .admin-modal__content::-webkit-scrollbar {
            width: 8px;
        }

        .admin-modal__content::-webkit-scrollbar-track {
            background: var(--panel-2);
            border-radius: 4px;
        }

        .admin-modal__content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .admin-modal__content::-webkit-scrollbar-thumb:hover {
            background: var(--brand);
        }

        @media (max-width: 640px) {
            .admin-modal {
                padding: 1rem;
            }

            .admin-modal__content {
                max-width: 100%;
            }

            .order-detail-group {
                padding: 0.75rem;
            }

            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .order-total-section {
                flex-direction: column;
                gap: 0.75rem;
                text-align: center;
            }
        }
    </style>
    @endpush
</x-admin-layout>
