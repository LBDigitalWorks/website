<x-admin-layout>
    <x-slot name="pageTitle">{{ $payoutRecipient->name }} - Payout History</x-slot>

    <div class="admin-breadcrumb">
        <a href="{{ route('admin.payout-recipients.index') }}">Payout Recipients</a>
        <span>/</span>
        <span>{{ $payoutRecipient->name }}</span>
    </div>

    <div class="recipient-header">
        <div class="recipient-info">
            <h2 class="recipient-name">{{ $payoutRecipient->name }}</h2>
            <div class="recipient-meta">
                <span class="recipient-email">{{ $payoutRecipient->email }}</span>
                @if($payoutRecipient->active)
                    <span class="admin-status-badge admin-status-badge--success">Active</span>
                @else
                    <span class="admin-status-badge admin-status-badge--error">Inactive</span>
                @endif
            </div>
        </div>
        <div class="recipient-actions">
            <a href="{{ route('admin.payout-recipients.edit', $payoutRecipient) }}" class="btn btn--primary">
                Edit Recipient
            </a>
        </div>
    </div>

    <div class="recipient-stats">
        <div class="stat-card">
            <div class="stat-label">Payout Percentage</div>
            <div class="stat-value">{{ number_format($payoutRecipient->percentage, 2) }}%</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Payouts</div>
            <div class="stat-value">{{ $payouts->total() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value stat-value--success">
                {{ $payouts->where('status', 'completed')->count() }}
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Failed</div>
            <div class="stat-value stat-value--error">
                {{ $payouts->where('status', 'failed')->count() }}
            </div>
        </div>
    </div>

    <div class="recipient-details">
        <h3>Account Details</h3>
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Stripe Account ID:</span>
                <code class="detail-value">{{ $payoutRecipient->stripe_account_id }}</code>
            </div>
            @if($payoutRecipient->notes)
                <div class="detail-item detail-item--full">
                    <span class="detail-label">Notes:</span>
                    <span class="detail-value">{{ $payoutRecipient->notes }}</span>
                </div>
            @endif
            <div class="detail-item">
                <span class="detail-label">Created:</span>
                <span class="detail-value">{{ $payoutRecipient->created_at->format('M d, Y H:i') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Last Updated:</span>
                <span class="detail-value">{{ $payoutRecipient->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <div class="payout-history">
        <h3>Payout History</h3>

        @if($payouts->isEmpty())
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <p>No payouts yet for this recipient</p>
            </div>
        @else
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Order ID</th>
                            <th>Amount</th>
                            <th>Percentage</th>
                            <th>Status</th>
                            <th>Stripe Transfer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payouts as $payout)
                            <tr>
                                <td>{{ $payout->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders') }}?order_id={{ $payout->order_id }}" class="admin-link">
                                        #{{ $payout->order_id }}
                                    </a>
                                </td>
                                <td class="amount-cell">${{ number_format($payout->amount_cents / 100, 2) }}</td>
                                <td>{{ number_format($payout->percentage_used, 2) }}%</td>
                                <td>
                                    @if($payout->status === 'completed')
                                        <span class="admin-status-badge admin-status-badge--success">Completed</span>
                                    @elseif($payout->status === 'failed')
                                        <span class="admin-status-badge admin-status-badge--error">Failed</span>
                                    @elseif($payout->status === 'processing')
                                        <span class="admin-status-badge admin-status-badge--warning">Processing</span>
                                    @else
                                        <span class="admin-status-badge">{{ ucfirst($payout->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payout->stripe_transfer_id)
                                        <code class="admin-code">{{ Str::limit($payout->stripe_transfer_id, 18) }}</code>
                                    @elseif($payout->error_message)
                                        <span class="error-message" title="{{ $payout->error_message }}">
                                            Error: {{ Str::limit($payout->error_message, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>

    @push('styles')
    <style>
        .admin-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            font-size: 0.875rem;
            color: var(--muted);
        }

        .admin-breadcrumb a {
            color: var(--brand);
            text-decoration: none;
        }

        .admin-breadcrumb a:hover {
            text-decoration: underline;
        }

        .recipient-header {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: start;
        }

        .recipient-name {
            font-family: 'Cinzel', serif;
            font-size: 1.75rem;
            margin: 0 0 0.5rem 0;
            color: var(--text);
        }

        .recipient-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .recipient-email {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .recipient-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--muted);
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
        }

        .stat-value--success {
            color: #4caf50;
        }

        .stat-value--error {
            color: #f44336;
        }

        .recipient-details {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .recipient-details h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0 0 1.5rem 0;
            color: var(--text);
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .detail-item--full {
            grid-column: 1 / -1;
        }

        .detail-label {
            font-size: 0.875rem;
            color: var(--muted);
            font-weight: 500;
        }

        .detail-value {
            color: var(--text);
            font-size: 0.95rem;
        }

        .payout-history {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
        }

        .payout-history h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0 0 1.5rem 0;
            color: var(--text);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }

        .empty-state svg {
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .admin-table-wrapper {
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: var(--panel-2);
        }

        .admin-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--text);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        .admin-table td {
            padding: 1rem;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        .admin-table tbody tr:hover {
            background: var(--panel-2);
        }

        .amount-cell {
            font-weight: 700;
            font-size: 1rem;
            color: #4caf50;
        }

        .admin-link {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        .admin-link:hover {
            text-decoration: underline;
        }

        .admin-code {
            background: var(--panel-2);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.813rem;
            color: var(--muted);
        }

        .error-message {
            color: #f44336;
            font-size: 0.875rem;
            cursor: help;
        }

        .text-muted {
            color: var(--muted);
        }

        .admin-status-badge {
            background: var(--panel-2);
            border: 1px solid var(--border);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }

        .admin-status-badge--success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-status-badge--error {
            background: rgba(244, 67, 54, 0.1);
            border-color: #f44336;
            color: #f44336;
        }

        .admin-status-badge--warning {
            background: rgba(255, 152, 0, 0.1);
            border-color: #ff9800;
            color: #ff9800;
        }

        .pagination-wrapper {
            margin-top: 1rem;
        }
    </style>
    @endpush
</x-admin-layout>
