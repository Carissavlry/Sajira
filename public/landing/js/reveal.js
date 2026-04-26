/* ═══════════════════════════════════════════════════
   SAJIRA LANDING PAGE — reveal.js
   Intersection Observer · Reveal on Scroll
═══════════════════════════════════════════════════ */

(function () {

  /* ── REVEAL ELEMENTS ── */
  const revealEls = document.querySelectorAll('.reveal, .fade-up, .line-draw');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  revealEls.forEach(el => observer.observe(el));

  /* ── DAMPAK COUNTER ANIMATION ── */
  const counters = document.querySelectorAll('[data-count]');

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      counterObserver.unobserve(e.target);

      const target   = parseFloat(e.target.dataset.count);
      const suffix   = e.target.dataset.suffix || '';
      const decimals = e.target.dataset.decimals || 0;
      const duration = 1800;
      const start    = performance.now();

      function tick(now) {
        const elapsed  = now - start;
        const progress = Math.min(elapsed / duration, 1);
        /* Ease out quart */
        const eased = 1 - Math.pow(1 - progress, 4);
        const value = (target * eased).toFixed(decimals);
        e.target.textContent = value + suffix;
        if (progress < 1) requestAnimationFrame(tick);
      }

      requestAnimationFrame(tick);
    });
  }, { threshold: 0.5 });

  counters.forEach(el => counterObserver.observe(el));

  /* ── CARA KERJA TABS ── */
  const tabs = document.querySelectorAll('.ck-tab');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      /* Deactivate all */
      tabs.forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.ck-steps').forEach(s => s.classList.remove('active'));

      /* Activate clicked */
      tab.classList.add('active');
      const target = document.getElementById(tab.dataset.target);
      if (target) {
        target.classList.add('active');
        /* Re-trigger reveals inside newly shown steps */
        target.querySelectorAll('.reveal').forEach(el => {
          el.classList.remove('visible');
          setTimeout(() => observer.observe(el), 50);
        });
      }
    });
  });

  /* ── NAVBAR SCROLL STATE ── */
  const nav = document.getElementById('mainNav');

  window.addEventListener('scroll', () => {
    if (!nav) return;
    nav.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  /* ── MOBILE MENU ── */
  const hamburger   = document.getElementById('hamburger');
  const mobileMenu  = document.getElementById('mobileMenu');
  const menuClose   = document.getElementById('menuClose');

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      mobileMenu.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  }

  if (menuClose && mobileMenu) {
    menuClose.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      document.body.style.overflow = '';
    });
  }

  /* Close mobile menu on link click */
  document.querySelectorAll('#mobileMenu a').forEach(a => {
    a.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      document.body.style.overflow = '';
    });
  });

})();