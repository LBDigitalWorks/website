<x-app-layout>
    <section class="section">
        <div class="container">
            <!-- Header Section (Full Width) -->
            <div class="store-header">
                <h1 class="h2">Webstore</h1>
                <p class="muted">Purchase items for instant in-game delivery. All prices in USD.</p>

                <!-- Category Filter Pills -->
                <div class="filter-pills" style="margin: 2rem 0;">
                    <button class="pill" data-category="all" onclick="filterProducts('all')">All</button>
                    <button class="pill" data-category="cosmetics" onclick="filterProducts('cosmetics')">Cosmetics</button>
                    <button class="pill" data-category="boosts" onclick="filterProducts('boosts')">Boosts</button>
                    <button class="pill" data-category="utility" onclick="filterProducts('utility')">Utility</button>
                </div>
            </div>

            <!-- Store Layout: Products + Cart -->
            <div class="store-layout">
                <!-- Left Side - Products -->
                <div class="store-products">
                    <!-- Products Grid - 5 Column Grid Layout -->
                    <div class="product-grid-icons" id="productGrid">
                @forelse($products as $product)
                    <article class="product-tile reveal" data-category="{{ $product->category }}">
                        <div class="product-tile__icon">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            @else
                                <div class="product-tile__icon-placeholder">
                                    @switch($product->category)
                                        @case('cosmetics')
                                            ✨
                                            @break
                                        @case('boosts')
                                            ⚡
                                            @break
                                        @case('utility')
                                            🔧
                                            @break
                                        @default
                                            🎁
                                    @endswitch
                                </div>
                            @endif
                        </div>
                        <div class="product-tile__info">
                            <h3 class="product-tile__name">{{ $product->name }}</h3>
                            <p class="product-tile__price">{{ $product->formatted_price }}</p>
                        </div>
                        <button class="btn btn--primary btn--sm btn--block"
                                onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price_cents }})">
                            Add to Cart
                        </button>
                    </article>
                @empty
                    <p class="muted">No products available at this time.</p>
                @endforelse
                    </div>
                </div>

                <!-- Right Side - Shopping Cart (Sticky) -->
                <div class="store-cart">
                    <div class="cart-sidebar">
                        <div class="cart-sidebar__header">
                            <h3 class="h4">Shopping Cart</h3>
                            <span class="cart-badge" id="cartBadgeSidebar">0</span>
                        </div>

                        <div class="cart-sidebar__body" id="cartBody">
                            <p class="muted" style="text-align:center; padding:2rem 0;">Your cart is empty.</p>
                        </div>

                        <div class="cart-sidebar__footer" id="cartFooter" style="display:none;">
                            <!-- Coupon Section -->
                            <div class="coupon-section" id="couponSection">
                                <button type="button" class="coupon-toggle" onclick="toggleCouponInput()" id="couponToggle">
                                    <span>Have a coupon code?</span>
                                    <span class="coupon-toggle__icon">▼</span>
                                </button>
                                <div class="coupon-input-wrapper" id="couponInputWrapper" style="display:none;">
                                    <input
                                        type="text"
                                        id="couponCode"
                                        class="coupon-input"
                                        placeholder="Enter code"
                                        maxlength="50"
                                        style="text-transform: uppercase;"
                                    />
                                    <button type="button" class="btn btn--sm btn--ghost" onclick="applyCoupon()">Apply</button>
                                </div>
                                <div id="couponMessage" class="coupon-message"></div>
                                <div id="couponApplied" class="coupon-applied" style="display:none;">
                                    <div class="coupon-applied__info">
                                        <span class="coupon-applied__code" id="appliedCouponCode"></span>
                                        <span class="coupon-applied__discount" id="appliedCouponDiscount"></span>
                                    </div>
                                    <button type="button" class="coupon-remove" onclick="removeCoupon()" aria-label="Remove coupon">×</button>
                                </div>
                            </div>

                            <!-- Cart Totals -->
                            <div class="cart-totals">
                                <div class="cart-subtotal" id="cartSubtotalRow" style="display:none;">
                                    <span>Subtotal:</span>
                                    <span id="cartSubtotal">$0.00</span>
                                </div>
                                <div class="cart-discount" id="cartDiscountRow" style="display:none;">
                                    <span>Discount:</span>
                                    <span id="cartDiscount">-$0.00</span>
                                </div>
                                <div class="cart-total">
                                    <span>Total:</span>
                                    <span id="cartTotal">$0.00</span>
                                </div>
                            </div>

                            <button class="btn btn--primary btn--block" onclick="proceedToCheckout()">
                                Checkout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Checkout Modal -->
    <div id="checkoutModal" class="modal" style="display:none;">
        <div class="modal__content">
            <h2 class="h3">Checkout</h2>
            <p class="muted">Enter your in-game name to complete your purchase.</p>

            <form id="checkoutForm" onsubmit="submitCheckout(event)">
                @csrf
                <label>
                    <span>In-game Name (IGN)</span>
                    <input type="text" name="ign" class="input" maxlength="16" placeholder="Your IGN" required>
                </label>

                <div class="checkout-summary">
                    <h4 class="h5">Order Summary</h4>
                    <div id="checkoutItems"></div>
                    <hr style="margin: 1rem 0;">
                    <div style="display:flex; justify-content:space-between; font-weight:bold;">
                        <span>Total:</span>
                        <span id="checkoutTotal">$0.00</span>
                    </div>
                </div>

                <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                    <button type="button" class="btn btn--ghost" onclick="closeCheckout()">Cancel</button>
                    <button type="submit" class="btn btn--primary">Confirm Purchase</button>
                </div>
            </form>
        </div>
        <div class="modal__overlay" onclick="closeCheckout()"></div>
    </div>

    @push('scripts')
    <script>
        // Cart state
        let cart = JSON.parse(localStorage.getItem('elvarg_cart') || '{}');

        // Coupon state
        let appliedCoupon = null;
        let subtotalCents = 0;
        let discountCents = 0;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            renderCart();
            updateCartBadge();

            // Set first filter as active
            document.querySelector('.pill[data-category="all"]').classList.add('active');
        });

        // Filter products
        function filterProducts(category) {
            const tiles = document.querySelectorAll('.product-tile');
            const pills = document.querySelectorAll('.pill');

            pills.forEach(p => p.classList.remove('active'));
            document.querySelector(`.pill[data-category="${category}"]`).classList.add('active');

            tiles.forEach(tile => {
                if (category === 'all' || tile.dataset.category === category) {
                    tile.style.display = 'flex';
                } else {
                    tile.style.display = 'none';
                }
            });
        }

        // Add to cart
        function addToCart(id, name, price) {
            if (!cart[id]) {
                cart[id] = { id, name, price, qty: 0 };
            }
            cart[id].qty++;

            saveCart();
            renderCart();
            updateCartBadge();

            // Show success feedback
            showNotification(`Added ${name} to cart!`);
        }

        // Update cart badge
        function updateCartBadge() {
            const headerBadge = document.getElementById('cartCount');
            const sidebarBadge = document.getElementById('cartBadgeSidebar');
            const total = Object.values(cart).reduce((sum, item) => sum + item.qty, 0);

            // Update header badge
            if (headerBadge) {
                if (total > 0) {
                    headerBadge.textContent = total;
                    headerBadge.hidden = false;
                } else {
                    headerBadge.hidden = true;
                }
            }

            // Update sidebar badge
            if (sidebarBadge) {
                sidebarBadge.textContent = total;
            }
        }

        // Render cart
        function renderCart() {
            const body = document.getElementById('cartBody');
            const footer = document.getElementById('cartFooter');
            const items = Object.values(cart);

            if (items.length === 0) {
                body.innerHTML = '<p class="muted">Your cart is empty.</p>';
                footer.style.display = 'none';
                return;
            }

            // Calculate subtotal
            subtotalCents = 0;
            let html = '<div class="cart-items">';

            items.forEach(item => {
                const itemTotal = item.price * item.qty;
                subtotalCents += itemTotal;

                html += `
                    <div class="cart-item">
                        <div class="cart-item__info">
                            <div class="cart-item__name">${item.name}</div>
                            <div class="cart-item__price">$${(item.price / 100).toFixed(2)} each</div>
                        </div>
                        <div class="cart-item__controls">
                            <button onclick="decrementCart(${item.id})" class="btn-qty">−</button>
                            <span class="qty">${item.qty}</span>
                            <button onclick="incrementCart(${item.id})" class="btn-qty">+</button>
                        </div>
                        <div class="cart-item__total">$${(itemTotal / 100).toFixed(2)}</div>
                        <button onclick="removeFromCart(${item.id})" class="btn-remove" aria-label="Remove">&times;</button>
                    </div>
                `;
            });

            html += '</div>';
            body.innerHTML = html;

            // Update totals
            updateCartTotals();

            footer.style.display = 'block';
        }

        // Update cart totals (subtotal, discount, total)
        function updateCartTotals() {
            const finalTotal = subtotalCents - discountCents;

            // Show/hide subtotal and discount rows if coupon is applied
            if (appliedCoupon) {
                document.getElementById('cartSubtotalRow').style.display = 'flex';
                document.getElementById('cartDiscountRow').style.display = 'flex';
                document.getElementById('cartSubtotal').textContent = `$${(subtotalCents / 100).toFixed(2)}`;
                document.getElementById('cartDiscount').textContent = `-$${(discountCents / 100).toFixed(2)}`;
            } else {
                document.getElementById('cartSubtotalRow').style.display = 'none';
                document.getElementById('cartDiscountRow').style.display = 'none';
            }

            document.getElementById('cartTotal').textContent = `$${(finalTotal / 100).toFixed(2)}`;
        }

        // Cart quantity controls
        function incrementCart(id) {
            cart[id].qty++;
            saveCart();
            updateCartBadge();
            renderCart();
        }

        function decrementCart(id) {
            if (cart[id].qty > 1) {
                cart[id].qty--;
            } else {
                delete cart[id];
            }
            saveCart();
            updateCartBadge();
            renderCart();
        }

        function removeFromCart(id) {
            delete cart[id];
            saveCart();
            updateCartBadge();
            renderCart();
        }

        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('elvarg_cart', JSON.stringify(cart));
        }

        // Toggle coupon input
        function toggleCouponInput() {
            const wrapper = document.getElementById('couponInputWrapper');
            const toggle = document.getElementById('couponToggle');
            const icon = toggle.querySelector('.coupon-toggle__icon');

            if (wrapper.style.display === 'none') {
                wrapper.style.display = 'flex';
                icon.textContent = '▲';
            } else {
                wrapper.style.display = 'none';
                icon.textContent = '▼';
            }
        }

        // Apply coupon
        async function applyCoupon() {
            const codeInput = document.getElementById('couponCode');
            const code = codeInput.value.trim().toUpperCase();
            const messageEl = document.getElementById('couponMessage');

            if (!code) {
                showCouponMessage('Please enter a coupon code', 'error');
                return;
            }

            messageEl.textContent = 'Validating...';
            messageEl.className = 'coupon-message';
            messageEl.style.display = 'block';

            try {
                const response = await fetch('{{ route('store.validate-coupon') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code,
                        subtotal_cents: subtotalCents,
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    appliedCoupon = data.coupon;
                    discountCents = data.discount_cents;

                    // Hide input, show applied coupon
                    document.getElementById('couponInputWrapper').style.display = 'none';
                    document.getElementById('couponToggle').style.display = 'none';
                    document.getElementById('couponApplied').style.display = 'flex';
                    document.getElementById('appliedCouponCode').textContent = data.coupon.code;
                    document.getElementById('appliedCouponDiscount').textContent = `-${data.discount_formatted}`;

                    showCouponMessage(`✓ Coupon applied! ${data.discount_formatted} off`, 'success');

                    // Update cart totals
                    updateCartTotals();

                    // Clear input
                    codeInput.value = '';
                } else {
                    showCouponMessage(data.message, 'error');
                }
            } catch (error) {
                console.error('Coupon validation error:', error);
                showCouponMessage('Failed to apply coupon. Please try again.', 'error');
            }
        }

        // Remove coupon
        function removeCoupon() {
            appliedCoupon = null;
            discountCents = 0;

            // Reset UI
            document.getElementById('couponToggle').style.display = 'block';
            document.getElementById('couponApplied').style.display = 'none';
            document.getElementById('couponMessage').style.display = 'none';
            document.getElementById('couponCode').value = '';

            // Update cart totals
            updateCartTotals();

            showNotification('Coupon removed');
        }

        // Show coupon message
        function showCouponMessage(message, type) {
            const messageEl = document.getElementById('couponMessage');
            messageEl.textContent = message;
            messageEl.className = `coupon-message coupon-message--${type}`;
            messageEl.style.display = 'block';

            if (type === 'success') {
                setTimeout(() => {
                    messageEl.style.display = 'none';
                }, 3000);
            }
        }

        // Proceed to checkout
        function proceedToCheckout() {
            const items = Object.values(cart);
            if (items.length === 0) return;

            // Render checkout summary
            let html = '';
            let total = 0;

            items.forEach(item => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                html += `
                    <div style="display:flex; justify-content:space-between; margin:0.5rem 0;">
                        <span>${item.name} × ${item.qty}</span>
                        <span>$${(itemTotal / 100).toFixed(2)}</span>
                    </div>
                `;
            });

            document.getElementById('checkoutItems').innerHTML = html;
            document.getElementById('checkoutTotal').textContent = `$${(total / 100).toFixed(2)}`;

            // Show modal
            document.getElementById('checkoutModal').style.display = 'flex';
        }

        // Close checkout
        function closeCheckout() {
            document.getElementById('checkoutModal').style.display = 'none';
        }

        // Submit checkout
        async function submitCheckout(e) {
            e.preventDefault();

            const form = e.target;
            const ign = form.ign.value.trim();
            const items = Object.values(cart);
            const finalTotal = subtotalCents - discountCents;

            // Disable submit button
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            try {
                const response = await fetch('{{ route('store.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        ign: ign,
                        items: items,
                        total_cents: finalTotal,
                        coupon_code: appliedCoupon ? appliedCoupon.code : null
                    })
                });

                const data = await response.json();

                if (data.success && data.checkout_url) {
                    // Clear cart and coupon
                    cart = {};
                    appliedCoupon = null;
                    discountCents = 0;
                    saveCart();
                    updateCartBadge();

                    // Redirect to Stripe Checkout
                    window.location.href = data.checkout_url;
                } else {
                    alert(data.message || 'Checkout failed. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            } catch (error) {
                console.error('Checkout error:', error);
                alert('An error occurred. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }

        // Show notification
        function showNotification(message) {
            // Simple alert for now - can be upgraded to toast notification
            const notif = document.createElement('div');
            notif.className = 'notification';
            notif.textContent = message;
            notif.style.cssText = 'position:fixed; bottom:2rem; right:2rem; background:var(--brand); color:white; padding:1rem 1.5rem; border-radius:var(--radius); z-index:9999; animation: slideIn 0.3s;';
            document.body.appendChild(notif);

            setTimeout(() => {
                notif.remove();
            }, 2000);
        }
    </script>

    <style>
        @keyframes slideIn {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Custom Scrollbar - Themed */
        .cart-sidebar__body::-webkit-scrollbar {
            width: 8px;
        }

        .cart-sidebar__body::-webkit-scrollbar-track {
            background: var(--panel-2);
            border-radius: 4px;
        }

        .cart-sidebar__body::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .cart-sidebar__body::-webkit-scrollbar-thumb:hover {
            background: var(--brand);
        }

        /* Firefox scrollbar */
        .cart-sidebar__body {
            scrollbar-width: thin;
            scrollbar-color: var(--border) var(--panel-2);
        }

        /* Checkout Modal Styling */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal__overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
        }

        .modal__content {
            position: relative;
            z-index: 1;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                        0 0 0 1px rgba(155, 92, 255, 0.2);
        }

        .modal__content .h3 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .modal__content > p.muted {
            margin-bottom: 1.5rem;
        }

        .modal__content label {
            display: block;
            margin-bottom: 1.5rem;
        }

        .modal__content label span {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text);
        }

        .modal__content .input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .modal__content .input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .checkout-summary {
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .checkout-summary .h5 {
            margin-top: 0;
            margin-bottom: 1rem;
            color: var(--text);
        }

        .checkout-summary hr {
            border: none;
            border-top: 1px solid var(--border);
        }

        .checkout-summary > div:last-child {
            color: var(--text);
            font-size: 1.125rem;
        }

        .checkout-summary > div:last-child span:last-child {
            color: var(--brand);
        }

        /* Modal Buttons */
        .modal__content .btn {
            flex: 1;
        }

        /* Modal Scrollbar */
        .modal__content::-webkit-scrollbar {
            width: 8px;
        }

        .modal__content::-webkit-scrollbar-track {
            background: var(--panel-2);
            border-radius: 4px;
        }

        .modal__content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .modal__content::-webkit-scrollbar-thumb:hover {
            background: var(--brand);
        }

        .modal__content {
            scrollbar-width: thin;
            scrollbar-color: var(--border) var(--panel-2);
        }

        /* Store Header (Full Width) */
        .store-header {
            margin-bottom: 2rem;
        }

        /* Store Layout - Products + Cart Sidebar */
        .store-layout {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
        }

        .store-products {
            flex: 1;
            min-width: 0;
        }

        .store-cart {
            width: 320px;
            flex-shrink: 0;
        }

        .cart-sidebar {
            position: sticky;
            top: 2rem;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .cart-sidebar__header {
            padding: 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-sidebar__header .h4 {
            margin: 0;
        }

        .cart-badge {
            background: var(--brand);
            color: white;
            padding: 0.25rem 0.625rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            min-width: 24px;
            text-align: center;
        }

        .cart-sidebar__body {
            padding: 1rem;
            max-height: 400px;
            overflow-y: auto;
        }

        .cart-sidebar__footer {
            padding: 1.25rem;
            border-top: 1px solid var(--border);
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text);
        }

        .cart-total span:last-child {
            color: var(--brand);
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            position: relative;
        }

        .cart-item__info {
            flex: 1;
            min-width: 0;
        }

        .cart-item__name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.25rem;
        }

        .cart-item__price {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .cart-item__controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-qty {
            width: 24px;
            height: 24px;
            padding: 0;
            background: var(--panel);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            line-height: 1;
            transition: all 0.2s ease;
        }

        .btn-qty:hover {
            border-color: var(--brand);
            background: rgba(155, 92, 255, 0.1);
        }

        .cart-item__controls .qty {
            font-size: 0.875rem;
            font-weight: 600;
            min-width: 20px;
            text-align: center;
        }

        .cart-item__total {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--brand);
            margin-left: auto;
        }

        .btn-remove {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            width: 20px;
            height: 20px;
            padding: 0;
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 1.25rem;
            line-height: 1;
            transition: color 0.2s ease;
        }

        .btn-remove:hover {
            color: #ff4444;
        }

        /* Product Grid - 5 Column Layout */
        .product-grid-icons {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
        }

        .product-tile {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.2s ease;
            position: relative;
        }

        .product-tile:hover {
            border-color: var(--brand);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(155, 92, 255, 0.25);
        }

        .product-tile__icon {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
            border-radius: 12px;
            background: var(--panel-2);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-tile__icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-tile__icon-placeholder {
            font-size: 2rem;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        .product-tile__info {
            flex: 1;
            margin-bottom: 1rem;
            width: 100%;
        }

        .product-tile__name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
            margin: 0 0 0.5rem 0;
            font-family: 'Cinzel', serif;
            line-height: 1.3;
            min-height: 2.6em;
        }

        .product-tile__price {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--brand);
            margin: 0;
        }

        .product-tile .btn--block {
            width: 100%;
            font-size: 0.875rem;
        }

        /* Responsive Grid and Layout */
        @media (max-width: 1600px) {
            .product-grid-icons {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 1300px) {
            .product-grid-icons {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1100px) {
            .store-layout {
                flex-direction: column;
            }

            .store-cart {
                width: 100%;
                order: -1;
            }

            .cart-sidebar {
                position: relative;
                top: 0;
            }

            .cart-sidebar__body {
                max-height: 300px;
            }

            .product-grid-icons {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        @media (max-width: 960px) {
            .product-grid-icons {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 768px) {
            .product-grid-icons {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 640px) {
            .product-grid-icons {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }

            .product-tile {
                padding: 1rem;
            }

            .product-tile__icon {
                width: 48px;
                height: 48px;
            }

            .product-tile__icon-placeholder {
                font-size: 1.5rem;
            }

            .product-tile__name {
                font-size: 0.875rem;
            }

            .product-tile__price {
                font-size: 1rem;
            }
        }

        /* Filter pills styling */
        .filter-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pill {
            background: var(--panel-2);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pill:hover {
            border-color: var(--brand);
            background: rgba(155, 92, 255, 0.1);
        }

        .pill.active {
            background: var(--brand);
            border-color: var(--brand);
            color: white;
        }

        /* Coupon Section Styling */
        .coupon-section {
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .coupon-toggle {
            width: 100%;
            background: transparent;
            border: none;
            color: var(--text);
            padding: 0.5rem 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }

        .coupon-toggle:hover {
            color: var(--brand);
        }

        .coupon-toggle__icon {
            font-size: 0.75rem;
            transition: transform 0.2s ease;
        }

        .coupon-input-wrapper {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }

        .coupon-input {
            flex: 1;
            padding: 0.5rem 0.75rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .coupon-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .coupon-input::placeholder {
            color: var(--muted);
        }

        .coupon-message {
            margin-top: 0.75rem;
            padding: 0.5rem;
            border-radius: 6px;
            font-size: 0.813rem;
            display: none;
        }

        .coupon-message--success {
            background: rgba(72, 187, 120, 0.1);
            border: 1px solid rgba(72, 187, 120, 0.3);
            color: #48bb78;
        }

        .coupon-message--error {
            background: rgba(229, 62, 62, 0.1);
            border: 1px solid rgba(229, 62, 62, 0.3);
            color: #e53e3e;
        }

        .coupon-applied {
            display: none;
            align-items: center;
            justify-content: space-between;
            background: rgba(155, 92, 255, 0.1);
            border: 1px solid rgba(155, 92, 255, 0.3);
            border-radius: 8px;
            padding: 0.75rem;
            margin-top: 0.75rem;
        }

        .coupon-applied__info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .coupon-applied__code {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--brand);
            text-transform: uppercase;
        }

        .coupon-applied__discount {
            font-size: 0.813rem;
            color: var(--text);
        }

        .coupon-remove {
            width: 24px;
            height: 24px;
            padding: 0;
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 1.5rem;
            line-height: 1;
            transition: color 0.2s ease;
        }

        .coupon-remove:hover {
            color: #e53e3e;
        }

        /* Cart Totals */
        .cart-totals {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .cart-subtotal,
        .cart-discount {
            display: flex;
            justify-content: space-between;
            font-size: 0.938rem;
            color: var(--muted);
        }

        .cart-discount span:last-child {
            color: #48bb78;
        }

        .cart-total {
            padding-top: 0.75rem;
            border-top: 1px solid var(--border);
        }
    </style>
    @endpush
</x-app-layout>
