/* ═══════════════════════════════════════════════════
   SAJIRA LANDING PAGE — main.js
   Smooth Scroll · Misc Interactions
═══════════════════════════════════════════════════ */

(function () {

  /* ── SMOOTH SCROLL (anchor links) ── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* ── ACTIVE NAV LINK ON SCROLL ── */
  const sections  = document.querySelectorAll('section[id]');
  const navLinks  = document.querySelectorAll('.nav-links a[href^="#"]');

  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const id = e.target.getAttribute('id');
      navLinks.forEach(a => {
        a.classList.toggle(
          'nav-active',
          a.getAttribute('href') === `#${id}`
        );
      });
    });
  }, { threshold: 0.4 });

  sections.forEach(s => sectionObserver.observe(s));

  /* ── NAV ACTIVE STYLE ── */
  const style = document.createElement('style');
  style.textContent = `.nav-links a.nav-active { color: var(--brandy) !important; }`;
  document.head.appendChild(style);

  /* ── TESTI MARQUEE PAUSE ON HOVER (touch support) ── */
  const track = document.querySelector('.testi-track');
  if (track) {
    track.addEventListener('touchstart', () => {
      track.style.animationPlayState = 'paused';
    }, { passive: true });
    track.addEventListener('touchend', () => {
      track.style.animationPlayState = 'running';
    }, { passive: true });
  }

  /* ── DUPLICATE TESTI CARDS FOR SEAMLESS MARQUEE ── */
  if (track) {
    const cards = track.innerHTML;
    track.innerHTML = cards + cards; /* duplicate for seamless loop */
  }

  /* ── CURSOR DOT (desktop only) ── */
  if (window.matchMedia('(pointer: fine)').matches) {
    const dot = document.createElement('div');
    dot.id = 'cursorDot';
    dot.style.cssText = `
      position: fixed;
      width: 6px; height: 6px;
      background: var(--brandy);
      border-radius: 50%;
      pointer-events: none;
      z-index: 99999;
      transition: transform 0.15s ease, opacity 0.3s ease;
      transform: translate(-50%, -50%);
      mix-blend-mode: difference;
      opacity: 0;
    `;
    document.body.appendChild(dot);

    const ring = document.createElement('div');
    ring.id = 'cursorRing';
    ring.style.cssText = `
      position: fixed;
      width: 28px; height: 28px;
      border: 1px solid rgba(222,197,158,0.4);
      border-radius: 50%;
      pointer-events: none;
      z-index: 99998;
      transition: transform 0.35s ease, width 0.3s ease, height 0.3s ease, opacity 0.3s ease;
      transform: translate(-50%, -50%);
      opacity: 0;
    `;
    document.body.appendChild(ring);

    let mx = 0, my = 0;
    let rx = 0, ry = 0;
    let cursorVisible = false;

    window.addEventListener('mousemove', e => {
      mx = e.clientX; my = e.clientY;
      dot.style.left = mx + 'px';
      dot.style.top  = my + 'px';

      /* Show on first move */
      if (!cursorVisible) {
        cursorVisible = true;
        dot.style.opacity  = '1';
        ring.style.opacity = '1';
        rx = mx; ry = my;
      }
    });

    /* Ring follows with lag */
    function animateRing() {
      rx += (mx - rx) * 0.12;
      ry += (my - ry) * 0.12;
      ring.style.left = rx + 'px';
      ring.style.top  = ry + 'px';
      requestAnimationFrame(animateRing);
    }
    /* Ring follows with lag — only start after first move */
    let ringStarted = false;
    window.addEventListener('mousemove', () => {
      if (!ringStarted) {
        ringStarted = true;
        rx = mx; ry = my;
        animateRing();
      }
    });

    /* Grow ring on hoverable elements */
    document.querySelectorAll('a, button, .ck-tab, .fitur-card, .dampak-card').forEach(el => {
      el.addEventListener('mouseenter', () => {
        ring.style.width       = '48px';
        ring.style.height      = '48px';
        ring.style.borderColor = 'rgba(222,197,158,0.7)';
      });
      el.addEventListener('mouseleave', () => {
        ring.style.width       = '28px';
        ring.style.height      = '28px';
        ring.style.borderColor = 'rgba(222,197,158,0.4)';
      });
    });
  }

  /* ── PAGE LOAD FADE IN ── */
  document.documentElement.style.opacity = '0';
  document.documentElement.style.transition = 'opacity 0.6s ease';
  window.addEventListener('load', () => {
    document.documentElement.style.opacity = '1';
  });

})();