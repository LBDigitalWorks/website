@props(['pageTitle' => 'Admin Panel'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Panel - {{ config('app.name', 'Laravel') }}</title>

    <!-- Elvarg Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&display=swap" rel="stylesheet">

    <!-- Elvarg Styles -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Admin Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar__header">
                <a href="{{ url('/') }}" class="admin-brand">
                    <img src="{{ asset('images/logo.webp') }}" alt="Logo" class="admin-logo"/>
                    <span class="admin-brand__text">{{ config('app.name') }}</span>
                </a>
            </div>

            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav__link {{ request()->is('admin') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.products') }}" class="admin-nav__link {{ request()->is('admin/products*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    Products
                </a>

                <a href="{{ route('admin.orders') }}" class="admin-nav__link {{ request()->is('admin/orders*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Orders
                </a>

                <a href="{{ route('admin.vote-sites') }}" class="admin-nav__link {{ request()->is('admin/vote-sites*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Vote Sites
                </a>

                <a href="{{ route('admin.users') }}" class="admin-nav__link {{ request()->is('admin/users*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Users
                </a>

                <a href="{{ route('admin.news') }}" class="admin-nav__link {{ request()->is('admin/news*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path>
                        <path d="M18 14h-8"></path>
                        <path d="M15 18h-5"></path>
                        <path d="M10 6h8v4h-8V6Z"></path>
                    </svg>
                    News
                </a>

                <a href="{{ route('admin.coupons') }}" class="admin-nav__link {{ request()->is('admin/coupons*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                        <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                        <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
                    </svg>
                    Coupons
                </a>

                <a href="{{ route('admin.payout-recipients.index') }}" class="admin-nav__link {{ request()->is('admin/payout-recipients*') ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                    Payout Recipients
                </a>

                <div class="admin-nav__divider"></div>

                <a href="{{ url('/') }}" class="admin-nav__link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Back to Site
                </a>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="admin-nav__link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Admin Main Content -->
        <main class="admin-main">
            <div class="admin-topbar">
                <h1 class="admin-title">{{ $pageTitle ?? 'Admin Panel' }}</h1>
                <div class="admin-topbar__user">
                    <span class="admin-user-name">{{ Auth::user()->name }}</span>
                    <span class="admin-badge">Admin</span>
                </div>
            </div>

            <div class="admin-content">
                @if (session('success'))
                    <div class="admin-alert admin-alert--success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="admin-alert admin-alert--error">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    @stack('scripts')

    <style>
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            background: var(--bg);
        }

        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: var(--panel);
            border-right: 1px solid var(--border);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-sidebar__header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .admin-logo {
            width: 40px;
            height: 40px;
        }

        .admin-brand__text {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
        }

        .admin-nav {
            padding: 1rem;
            flex: 1;
        }

        .admin-nav__link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--muted);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .admin-nav__link:hover {
            background: var(--panel-2);
            color: var(--text);
        }

        .admin-nav__link.is-active {
            background: linear-gradient(135deg, var(--brand), #b87fff);
            color: white;
        }

        .admin-nav__divider {
            height: 1px;
            background: var(--border);
            margin: 1rem 0;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            padding: 1.5rem 2rem;
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-title {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            margin: 0;
            color: var(--text);
        }

        .admin-topbar__user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-user-name {
            color: var(--text);
            font-weight: 600;
        }

        .admin-badge {
            background: var(--brand);
            color: white;
            padding: 0.25rem 0.625rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .admin-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        /* Alerts */
        .admin-alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .admin-alert--success {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4caf50;
            color: #4caf50;
        }

        .admin-alert--error {
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            color: #f44336;
        }

        /* Enhanced Table Styles */
        .admin-table-wrapper {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.1), rgba(155, 92, 255, 0.05));
            border-bottom: 2px solid var(--brand);
        }

        .admin-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 700;
            color: var(--brand);
            font-size: 0.813rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .admin-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .admin-table tbody tr:last-child {
            border-bottom: none;
        }

        .admin-table tbody tr:hover {
            background: rgba(155, 92, 255, 0.05);
            transform: scale(1.005);
        }

        .admin-table td {
            padding: 1.25rem 1.5rem;
            color: var(--text);
            font-size: 0.95rem;
            vertical-align: middle;
        }

        .admin-table-empty {
            text-align: center;
            padding: 4rem !important;
            color: var(--muted);
            font-size: 1.125rem;
        }

        .admin-table-actions {
            display: flex;
            gap: 0.625rem;
        }

        .admin-btn-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .admin-btn-icon:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(155, 92, 255, 0.4);
        }

        .admin-btn-icon--danger:hover {
            background: #f44336;
            border-color: #f44336;
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
        }

        .admin-category-badge {
            background: linear-gradient(135deg, var(--panel-2), var(--panel));
            border: 1px solid var(--border);
            padding: 0.375rem 0.875rem;
            border-radius: 6px;
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .admin-status-badge {
            background: var(--panel-2);
            border: 1px solid var(--border);
            padding: 0.375rem 0.875rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .admin-status-badge--success {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(76, 175, 80, 0.05));
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-status-badge--error {
            background: linear-gradient(135deg, rgba(244, 67, 54, 0.15), rgba(244, 67, 54, 0.05));
            border-color: #f44336;
            color: #f44336;
        }

        .admin-status-badge--warning {
            background: linear-gradient(135deg, rgba(255, 152, 0, 0.15), rgba(255, 152, 0, 0.05));
            border-color: #ff9800;
            color: #ff9800;
        }

        .admin-link {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .admin-link:hover {
            color: #b87fff;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .admin-sidebar.is-open {
                left: 0;
            }

            .admin-table-wrapper {
                overflow-x: auto;
            }

            .admin-table th,
            .admin-table td {
                padding: 1rem;
                font-size: 0.875rem;
            }
        }
    </style>
</body>
</html>
