//Main.js - LBDigitalWorks
(function () {
  function showAll() {
    document.querySelectorAll('.reveal').forEach(el => el.classList.add('is-visible'));
  }

  if (!('IntersectionObserver' in window)) { showAll(); return; }

  try {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });

    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.reveal').forEach(el => io.observe(el));
      // Fallback if nothing triggered yet
      setTimeout(() => {
        if (!document.querySelector('.reveal:not(.is-visible)')) return;
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('is-visible'));
      }, 800);
    });
  } catch (e) {
    console.error('Reveal error:', e);
    showAll();
  }
})();

// ===== Parallax (guarded; won’t throw)
(function () {
 const els = Array.from(
  document.querySelectorAll('[data-parallax]')
 ).filter(el => !el.matches('.hero__art, .hero__img'));  if (!els.length) return;
  let vw = window.innerWidth, vh = window.innerHeight;
  window.addEventListener('resize', () => { vw = innerWidth; vh = innerHeight; });
  document.addEventListener('mousemove', (e) => {
    const dx = (e.clientX / vw - 0.5), dy = (e.clientY / vh - 0.5);
    els.forEach(el => {
      const d = parseFloat(el.getAttribute('data-parallax') || '6');
      el.style.transform = `translate3d(${dx * d * -8}px, ${dy * d * -6}px,0)`;
    });
  });
})();

// ===== Rune particle background (guarded)
(function () {
  const c = document.getElementById('runeParticles');
  if (!c) return;
  const ctx = c.getContext('2d');
  let W, H, parts = [];
  const glyphs = ['ᚠ','ᚢ','ᚦ','ᚨ','ᚱ','ᛋ','ᛈ','ᛟ','✦','✧'];

  function resize() {
    W = c.width  = window.innerWidth;
    H = c.height = window.innerHeight;
    parts = new Array(60).fill(0).map(() => ({
      x: Math.random()*W, y: Math.random()*H,
      s: 0.6 + Math.random()*1.2,
      v: 0.2 + Math.random()*0.6,
      g: glyphs[(Math.random()*glyphs.length)|0],
      a: 0.25 + Math.random()*0.4
    }));
  }
  function tick() {
    ctx.clearRect(0,0,W,H);
    parts.forEach(p => {
      p.y += p.v; if (p.y > H+20) p.y = -20;
      ctx.save();
      ctx.globalAlpha = p.a;
      ctx.fillStyle = '#b998ff';
      ctx.font = `${14*p.s}px Cinzel, serif`;
      ctx.fillText(p.g, p.x, p.y);
      ctx.restore();
    });
    requestAnimationFrame(tick);
  }
  window.addEventListener('resize', resize);
  resize(); tick();
})();

// --- (Optional) Vote: simple placeholder hook
function claimVote(e){
  e?.preventDefault?.();
  const ignInput = (e?.target && e.target.ign) ? e.target.ign : document.getElementById('vote-ign');
  const msg = document.getElementById('claimMsg');
  const ign = ignInput?.value?.trim();
  if (!ign) { if(msg) msg.textContent = 'Please enter your in-game name.'; return false; }
  if (msg) {
    msg.textContent = 'Checking votes…';
    setTimeout(()=>{ msg.textContent = `✅ ${ign}, your vote reward is ready. Use ::claim in-game.`; }, 600);
  }
  return false;
}


// ---- Global cart badge updater (runs on every page)
(() => {
  const countEl = document.getElementById('cartCount');
  if (!countEl) return;

  function recalc() {
    try {
      const cart = JSON.parse(localStorage.getItem('elvarg_cart') || '[]');
      const n = cart.reduce((s, i) => s + (i.qty || 0), 0);
      if (n > 0) { countEl.textContent = n; countEl.hidden = false; }
      else { countEl.hidden = true; }
    } catch (e) { /* ignore */ }
  }

  // Expose so store.js can force-refresh after updates
  window.updateCartBadge = recalc;

  // Refresh when storage changes or tab regains focus
  window.addEventListener('storage', recalc);
  document.addEventListener('visibilitychange', recalc);

  // Initial paint
  recalc();

  // Also listen for a custom event if store.js wants to dispatch:
  document.addEventListener('elvarg:cart-changed', recalc);

  const body = new FormData();
body.append('ign', ign);
body.append('site', form.site.value || '0');

})();
