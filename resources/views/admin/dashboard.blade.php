<x-admin-layout>
    <x-slot name="pageTitle">Dashboard</x-slot>

    <!-- Stats Grid -->
    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-card__icon admin-stat-card__icon--primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="admin-stat-card__content">
                <div class="admin-stat-card__label">Total Users</div>
                <div class="admin-stat-card__value">{{ $total_users }}</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-card__icon admin-stat-card__icon--success">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <div class="admin-stat-card__content">
                <div class="admin-stat-card__label">Total Orders</div>
                <div class="admin-stat-card__value">{{ $total_orders }}</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-card__icon admin-stat-card__icon--warning">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
            </div>
            <div class="admin-stat-card__content">
                <div class="admin-stat-card__label">Total Products</div>
                <div class="admin-stat-card__value">{{ $total_products }}</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-card__icon admin-stat-card__icon--info">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="admin-stat-card__content">
                <div class="admin-stat-card__label">Total Votes</div>
                <div class="admin-stat-card__value">{{ $total_votes }}</div>
            </div>
        </div>
    </div>

    <!-- Recent Data Grid -->
    <div class="admin-grid">
        <!-- Recent Orders -->
        <div class="admin-panel">
            <div class="admin-panel__header">
                <h3 class="admin-panel__title">Recent Orders</h3>
                <a href="{{ route('admin.orders') }}" class="admin-link">View All</a>
            </div>
            <div class="admin-panel__body">
                @forelse($recent_orders as $order)
                    <div class="admin-list-item">
                        <div class="admin-list-item__content">
                            <div class="admin-list-item__title">Order #{{ $order->id }}</div>
                            <div class="admin-list-item__meta">{{ $order->ign }} • ${{ number_format($order->total_cents / 100, 2) }}</div>
                        </div>
                        <div class="admin-list-item__badge">{{ $order->status }}</div>
                    </div>
                @empty
                    <div class="admin-empty">No orders yet</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Votes -->
        <div class="admin-panel">
            <div class="admin-panel__header">
                <h3 class="admin-panel__title">Recent Votes</h3>
                <a href="{{ route('admin.vote-sites') }}" class="admin-link">Manage Sites</a>
            </div>
            <div class="admin-panel__body">
                @forelse($recent_votes as $vote)
                    <div class="admin-list-item">
                        <div class="admin-list-item__content">
                            <div class="admin-list-item__title">{{ $vote->username }}</div>
                            <div class="admin-list-item__meta">{{ $vote->voteSite->name ?? 'Unknown' }} • {{ \Carbon\Carbon::createFromTimestamp($vote->voted_on)->diffForHumans() }}</div>
                        </div>
                        <div class="admin-list-item__badge {{ $vote->claimed ? 'admin-list-item__badge--success' : 'admin-list-item__badge--warning' }}">
                            {{ $vote->claimed ? 'Claimed' : 'Pending' }}
                        </div>
                    </div>
                @empty
                    <div class="admin-empty">No votes yet</div>
                @endforelse
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .admin-stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-stat-card__icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .admin-stat-card__icon--primary {
            background: linear-gradient(135deg, var(--brand), #b87fff);
            color: white;
        }

        .admin-stat-card__icon--success {
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            color: white;
        }

        .admin-stat-card__icon--warning {
            background: linear-gradient(135deg, #ff9800, #ffa726);
            color: white;
        }

        .admin-stat-card__icon--info {
            background: linear-gradient(135deg, #2196f3, #42a5f5);
            color: white;
        }

        .admin-stat-card__label {
            color: var(--muted);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .admin-stat-card__value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text);
            font-family: 'Cinzel', serif;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        .admin-panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .admin-panel__header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-panel__title {
            font-family: 'Cinzel', serif;
            font-size: 1.125rem;
            margin: 0;
            color: var(--text);
        }

        .admin-link {
            color: var(--brand);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .admin-link:hover {
            color: #b87fff;
        }

        .admin-panel__body {
            padding: 1rem;
        }

        .admin-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.875rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .admin-list-item:last-child {
            margin-bottom: 0;
        }

        .admin-list-item__title {
            color: var(--text);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .admin-list-item__meta {
            color: var(--muted);
            font-size: 0.813rem;
        }

        .admin-list-item__badge {
            background: var(--panel);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .admin-list-item__badge--success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-list-item__badge--warning {
            background: rgba(255, 152, 0, 0.1);
            border-color: #ff9800;
            color: #ff9800;
        }

        .admin-empty {
            text-align: center;
            padding: 2rem;
            color: var(--muted);
        }

        @media (max-width: 1024px) {
            .admin-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @endpush
</x-admin-layout>
