<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="{{ config('app.name', 'Elvarg') }} logo" class="logo"/>
            <span class="wordmark">{{ config('app.name', 'Elvarg') }}</span>
        </a>
        <nav class="nav">
            <a class="nav__link {{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}">Home</a>
            <a class="nav__link {{ request()->is('downloads') ? 'is-active' : '' }}" href="{{ url('/downloads') }}">Download</a>
            <a class="nav__link {{ request()->is('highscores') ? 'is-active' : '' }}" href="{{ url('/highscores') }}">Highscores</a>
            <a class="nav__link {{ request()->is('vote') ? 'is-active' : '' }}" href="{{ url('/vote') }}">Vote</a>
            <a class="nav__link {{ request()->is('store') ? 'is-active' : '' }}" href="{{ url('/store') }}">Store</a>

            @auth
                <!-- Cart button (store.js will open the drawer) -->
                <a class="nav__link cart-link" href="#" id="openCart" aria-label="Open cart">
                    Cart <span id="cartCount" class="cart-count" hidden>0</span>
                </a>

                <a class="nav__link {{ request()->is('orders') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">Orders</a>

                <a class="btn btn--ghost" href="{{ route('dashboard') }}" style="{{ auth()->user()->is_admin ? 'margin-right: 0.5rem;' : '' }}">Dashboard</a>

                @if(auth()->user()->is_admin)
                    <a class="btn btn--primary" href="{{ route('admin.dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem; vertical-align: middle;">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        Admin
                    </a>
                @endif
            @else
                <a class="btn btn--ghost" href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </div>
</header>
