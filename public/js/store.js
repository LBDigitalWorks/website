//Store.js - LBDigitalWorks
(() => {
  // Use <base href="..."> from header.php so it works on localhost and live
  const BASE_HREF = (document.querySelector('base')?.href || '/').replace(/\/+$/, '') + '/';
  const PRODUCTS_URL = BASE_HREF + 'api/products.php';
  const CHECKOUT_URL = BASE_HREF + 'api/checkout.php';

  let CATALOG = [];
  let cart = loadCart();

  const grid  = document.getElementById('productGrid');
  const pills = Array.from(document.querySelectorAll('.pill-row .pill'));
  const drawer   = document.getElementById('cartDrawer');
  const listEl   = document.getElementById('cartItems');
  const totalEl  = document.getElementById('cartTotal');
  const closeBtn = drawer?.querySelector('.cart__close');
  const checkoutBtn = document.getElementById('checkoutBtn');
  const openCartBtn = document.getElementById('openCart');
  const cartCountEl = document.getElementById('cartCount');

  // --- Little themed overlay for status (redirecting...) ---
  let overlayEl = null;
  function showOverlay(msg = 'Redirecting to Stripe...') {
    if (overlayEl) return;
    overlayEl = document.createElement('div');
    overlayEl.style.cssText = `
      position:fixed; inset:0; z-index:9999; display:grid; place-items:center;
      background:rgba(0,0,0,.45); backdrop-filter: blur(6px);
    `;
    overlayEl.innerHTML = `
      <div style="
        background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
        border:1px solid var(--border); border-radius:18px; padding:22px 20px; 
        box-shadow: var(--shadow); text-align:center; width:min(380px, 92%);
      ">
        <div style="display:flex; align-items:center; justify-content:center; gap:10px;">
          <span class="spinner" style="
            width:16px;height:16px;border-radius:999px;border:2px solid rgba(255,255,255,.25);
            border-top-color:var(--brand); display:inline-block; animation:spin 0.8s linear infinite;
          "></span>
          <strong>${msg}</strong>
        </div>
        <p class="muted small" style="margin:.6rem 0 0">Do not refresh or close this tab.</p>
      </div>
      <style>@keyframes spin{ to{ transform:rotate(360deg)} }</style>
    `;
    document.body.appendChild(overlayEl);
  }
  function hideOverlay(){ overlayEl?.remove(); overlayEl = null; }

  const fmt = n => `$${(+n).toFixed(2)}`;
  const findProd = id => CATALOG.find(p => p.id === id);

  async function loadProducts() {
    try {
      const r = await fetch(PRODUCTS_URL, { cache: 'no-store' });
      CATALOG = await r.json();
      if (!Array.isArray(CATALOG)) CATALOG = [];
    } catch (e) {
      console.error('Failed to load products:', e);
      CATALOG = [];
    }
  }

  // Make newly-rendered cards visible (bypass reveal observer)
  function forceReveal(container) {
    container.querySelectorAll('.reveal').forEach(el => {
      // remove reveal animation or mark visible
      el.classList.add('is-visible');
    });
  }

  function renderProducts(filter = 'all') {
    if (!grid) return;
    const f = String(filter || 'all');
    const items = CATALOG.filter(p => f === 'all' ? true : p.cat === f);
    grid.innerHTML = items.map(p => {
      const imgSrc = isValidUrl(p.img) ? escapeHtml(p.img) : '/assets/img/placeholder.png';
      return `
      <div class="card reveal" data-cat="${escapeHtml(p.cat)}">
        <div class="product__img">
          <img src="${imgSrc}" alt="${escapeHtml(p.name)}" loading="lazy">
        </div>
        <div class="card__body">
          <div class="h5">${escapeHtml(p.name)}</div>
          <div class="price-row">
            <div class="price">${fmt(p.price)}</div>
            <button class="btn" data-add="${p.id}">Add</button>
          </div>
        </div>
      </div>
    `}).join('');

    // ensure the freshly injected cards are visible
    forceReveal(grid);
  }

  // Simple HTML escaper for names
  function escapeHtml(s){ return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

  // Validate URL to prevent javascript: and data: URI XSS
  function isValidUrl(url) {
    if (!url) return false;
    try {
      const parsed = new URL(url, window.location.origin);
      return parsed.protocol === 'http:' || parsed.protocol === 'https:';
    } catch {
      return false;
    }
  }

  pills.forEach(p => p.addEventListener('click', () => {
    pills.forEach(x => x.classList.remove('is-active'));
    p.classList.add('is-active');
    renderProducts(p.dataset.cat || 'all');
  }));

  grid?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-add]');
    if (!btn) return;
    addToCart(+btn.getAttribute('data-add'));
  });

  function loadCart() {
    try { return JSON.parse(localStorage.getItem('elvarg_cart') || '[]'); }
    catch { return []; }
  }
  function saveCart(){ localStorage.setItem('elvarg_cart', JSON.stringify(cart)); }
  function updateBadge(){
    const n = cart.reduce((s,i)=>s+i.qty,0);
    if (cartCountEl) {
      if (n>0){ cartCountEl.textContent = n; cartCountEl.hidden = false; }
      else cartCountEl.hidden = true;
    }
    document.dispatchEvent(new Event('elvarg:cart-changed'));
    if (window.updateCartBadge) window.updateCartBadge();
  }
  function openCart(){ if(!drawer) return; drawer.classList.remove('hidden'); setTimeout(()=>drawer.classList.add('is-open'), 10); }
  function closeCart(){ if(!drawer) return; drawer.classList.remove('is-open'); setTimeout(()=>drawer.classList.add('hidden'), 180); }

  openCartBtn?.addEventListener('click', (e)=>{ e.preventDefault(); openCart(); });
  closeBtn?.addEventListener('click', closeCart);
  drawer?.addEventListener('click', e => { if (e.target === drawer) closeCart(); });

  function addToCart(id){
    const p = findProd(id);
    if (!p) return;
    const row = cart.find(r=>r.id===id);
    if (row) row.qty += 1; else cart.push({ id, qty:1, price:p.price, name:p.name });
    saveCart(); renderCart(); openCart();
  }
  function removeFromCart(id){ cart = cart.filter(r=>r.id!==id); saveCart(); renderCart(); }
  function changeQty(id, d){
    const r = cart.find(x=>x.id===id); if(!r) return;
    r.qty = Math.max(1, r.qty + d); saveCart(); renderCart();
  }

  function renderCart(){
    if (!listEl || !totalEl) return;
    if (!cart.length){
      listEl.innerHTML = `<div class="muted small">Your cart is empty.</div>`;
      totalEl.textContent = '$0.00'; updateBadge(); if (checkoutBtn) checkoutBtn.disabled = true; return;
    }
    listEl.innerHTML = cart.map(r => `
      <div class="cart__row">
        <div class="cart__name">${escapeHtml(r.name)}</div>
        <div class="cart__qty">
          <button class="qbtn" data-q="${r.id}" data-d="-1">−</button>
          <span>${r.qty}</span>
          <button class="qbtn" data-q="${r.id}" data-d="1">+</button>
        </div>
        <div class="cart__price">${fmt(r.price*r.qty)}</div>
        <button class="rmv" data-r="${r.id}" aria-label="Remove">✕</button>
      </div>
    `).join('');
    const total = cart.reduce((s,r)=>s + r.price*r.qty, 0);
    totalEl.textContent = fmt(total);
    if (checkoutBtn) checkoutBtn.disabled = false;
    updateBadge();

    listEl.querySelectorAll('[data-q]').forEach(b=>{
      b.addEventListener('click', ()=> changeQty(+b.dataset.q, +b.dataset.d));
    });
    listEl.querySelectorAll('[data-r]').forEach(b=>{
      b.addEventListener('click', ()=> removeFromCart(+b.dataset.r));
    });
  }

  // Stripe Checkout redirect with status UI
  checkoutBtn?.addEventListener('click', async () => {
    if (!cart.length) return;
    const ign = prompt('Enter your IGN for delivery:', '') || '';
    if (!ign) return;

    const originalText = checkoutBtn.textContent;
    checkoutBtn.disabled = true;
    checkoutBtn.textContent = 'Processing...';

    try {
      const payload = { ign, items: cart.map(r => ({ id: r.id, qty: r.qty })) };
      const resp = await fetch(CHECKOUT_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const raw = await resp.text();
      let data;
      try { data = JSON.parse(raw); }
      catch { alert('Server returned non-JSON:\n\n' + raw); return; }

      if (!data.ok) { alert(data.error || 'Checkout error'); return; }

      if (data.url) {
        if (data.order_id) sessionStorage.setItem('elvarg_last_order', String(data.order_id));
        checkoutBtn.textContent = 'Redirecting to Stripe...';
        showOverlay('Redirecting to Stripe...');
        setTimeout(() => { window.location.href = data.url; }, 500);
      } else {
        alert('Unexpected server response (no redirect url).');
      }
    } catch (e) {
      alert('Network/Server error: ' + e.message);
    } finally {
      if (!overlayEl) {
        checkoutBtn.disabled = false;
        checkoutBtn.textContent = originalText;
      }
    }
  });

  (async function boot(){
    await loadProducts();
    renderProducts('all');
    renderCart();
  })();
})();
