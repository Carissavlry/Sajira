/* ═══════════════════════════════════════════════════
   SAJIRA — sequence.js v6 — PNG + all audit fixes
═══════════════════════════════════════════════════ */
(function () {
  const section = document.querySelector('.hero-sequence');
  if (!section) return;

  const sticky      = section.querySelector('.hero-sticky');
  const totalFrames = 96;
  const images      = new Array(totalFrames).fill(null);

  /* ── BUILD IMG ELEMENT ── */
  const imgEl = document.createElement('img');
  imgEl.style.cssText = `
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    image-rendering: auto;
    will-change: src;
    z-index: 0;
  `;
  sticky.insertBefore(imgEl, sticky.firstChild);

  /* Remove canvas if still exists */
  const canvas = document.getElementById('heroCanvas');
  if (canvas) canvas.remove();

  /* ── FRAME PATH ── */
  function framePath(i) {
    const num = String(i + 1).padStart(3, '0');
    return `/images/landing/ezgif-frame-${num}.png`;
  }

  /* ── PRELOAD ── */
  let currentFrame = -1;
  let targetFrame  = 0;
  let smoothFrame  = 0;
  let rafRunning   = false;

  /* Load frame 0 instantly */
  imgEl.src  = framePath(0);
  images[0]  = framePath(0);
  currentFrame = 0;

  /* Preload all in background */
  for (let i = 1; i < totalFrames; i++) {
    (function(idx) {
      setTimeout(() => {
        const img  = new Image();
        img.onload = () => { images[idx] = framePath(idx); };
        img.src    = framePath(idx);
      }, idx * 8);
    })(i);
  }

  /* ── SHOW FRAME ── */
  function showFrame(idx) {
    idx = Math.max(0, Math.min(totalFrames - 1, Math.round(idx)));
    if (idx === currentFrame) return;
    if (!images[idx]) return;
    currentFrame = idx;
    imgEl.src    = images[idx];
  }

  /* ── LERP LOOP ── */
  function lerp(a, b, t) { return a + (b - a) * t; }

  function renderLoop() {
    smoothFrame = lerp(smoothFrame, targetFrame, 0.18);
    showFrame(Math.round(smoothFrame));
    if (Math.abs(smoothFrame - targetFrame) > 0.4) {
      requestAnimationFrame(renderLoop);
    } else {
      showFrame(Math.round(targetFrame));
      rafRunning = false;
    }
  }

  /* ── TEXT BLOCKS ── */
  const textBlocks = [
    document.getElementById('heroT0'),
    document.getElementById('heroT1'),
    document.getElementById('heroT2'),
    document.getElementById('heroT3'),
  ];

  function showText(idx) {
    textBlocks.forEach((t, i) => {
      if (!t) return;
      t.classList.toggle('active', i === idx);
    });
  }

  /* ── SCROLL ── */
  const bar        = document.getElementById('heroProgressBar');
  const scrollHint = document.getElementById('scrollHint');

  window.addEventListener('scroll', () => {
    const sectionTop = section.getBoundingClientRect().top + window.scrollY;
    const scrollable = section.offsetHeight - window.innerHeight;
    const scrolled   = Math.max(0, window.scrollY - sectionTop);
    const progress   = Math.min(1, scrolled / Math.max(1, scrollable));

    targetFrame = progress * (totalFrames - 1);

    if (!rafRunning) {
      rafRunning = true;
      requestAnimationFrame(renderLoop);
    }

    if (bar) bar.style.width = (progress * 100) + '%';
    if (scrollHint) scrollHint.style.opacity = progress > 0.04 ? '0' : '1';

    if      (progress < 0.25) showText(0);
    else if (progress < 0.50) showText(1);
    else if (progress < 0.75) showText(2);
    else                       showText(3);
  }, { passive: true });

  showText(0);
})();