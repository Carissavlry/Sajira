<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sajira — Platform sisa produksi makanan. Temukan merchant lokal, hemat pengeluaran, kurangi food waste.">
  <title>Sajira — Selamatkan Makanan, Hemat Pengeluaran</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('landing/css/animations.css') }}">
  <link rel="stylesheet" href="{{ asset('landing/css/sections.css') }}">
</head>
<body>

<!-- ══════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════ -->
<nav id="mainNav">
  <a href="#" class="nav-logo">Sajira</a>

  <ul class="nav-links">
    <li><a href="#cara-kerja">Cara Kerja</a></li>
    <li><a href="#fitur">Fitur</a></li>
    <li><a href="#dampak">Dampak</a></li>
    <li><a href="#testimoni">Testimoni</a></li>
  </ul>

  <div class="nav-cta">
    <a href="{{ route('login') }}"    class="btn-nav-outline">Masuk</a>
    <a href="{{ route('register') }}" class="btn-nav-fill">Daftar Gratis</a>
  </div>

  <!-- Hamburger -->
  <div class="nav-hamburger" id="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- Mobile Menu -->
<div id="mobileMenu">
  <span class="menu-close" id="menuClose">✕</span>
  <a href="#cara-kerja">Cara Kerja</a>
  <a href="#fitur">Fitur</a>
  <a href="#dampak">Dampak</a>
  <a href="#testimoni">Testimoni</a>
  <div class="mobile-cta">
    <a href="{{ route('login') }}"    class="btn-nav-outline">Masuk</a>
    <a href="{{ route('register') }}" class="btn-nav-fill">Daftar Gratis</a>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     HERO — SCROLL SEQUENCE
══════════════════════════════════════════════ -->
<section class="hero-sequence">
  <div class="hero-sticky">

    <!-- Canvas: image sequence -->
    <canvas id="heroCanvas"></canvas>

    <!-- Gradient overlay -->
    <div class="hero-overlay"></div>

    <!-- Progress bar -->
    <div class="hero-progress" id="heroProgressBar"></div>

    <!-- Text blocks (4 stages) -->
    <div class="hero-texts">

      <!-- Stage 0 -->
      <div class="hero-text-block active" id="heroT0">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Platform Sisa Produksi Makanan
        </div>
        <h1>Setiap Makanan<br><em>Punya Nilai.</em></h1>
        <p>Sajira menghubungkan kamu dengan merchant lokal yang menjual sisa produksi makanan berkualitas dengan harga hemat.</p>
        <div class="hero-cta">
          <a href="{{ route('register') }}" class="btn-primary">Mulai Sekarang</a>
          <a href="#cara-kerja"             class="btn-outline">Pelajari Lebih</a>
        </div>
      </div>

      <!-- Stage 1 -->
      <div class="hero-text-block" id="heroT1">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Food Waste Solution
        </div>
        <h1>Jangan Biarkan<br><em>Terbuang Sia-sia.</em></h1>
        <p>Setiap hari, ribuan makanan layak konsumsi terbuang begitu saja. Bersama Sajira, kita ubah itu jadi manfaat nyata.</p>
      </div>

      <!-- Stage 2 -->
      <div class="hero-text-block" id="heroT2">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          94 Merchant Aktif
        </div>
        <h1>Temukan Merchant<br><em>Terbaik di Sekitarmu.</em></h1>
        <p>Dari restoran, kafe, hingga toko roti — temukan pilihan makanan surplus terlengkap dengan lokasi terdekat darimu.</p>
      </div>

      <!-- Stage 3 -->
      <div class="hero-text-block" id="heroT3">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Hemat · Lezat · Berkelanjutan
        </div>
        <h1>Hemat Pengeluaran,<br><em>Selamatkan Makanan.</em></h1>
        <p>Pesan sekarang dan nikmati makanan berkualitas dengan harga jauh lebih hemat. Delivery & takeaway tersedia.</p>
        <div class="hero-cta">
          <a href="{{ route('register') }}" class="btn-primary">Daftar Sekarang — Gratis</a>
        </div>
      </div>

    </div>

    <!-- Scroll hint -->
    <div class="scroll-hint" id="scrollHint">
      <div class="scroll-mouse"></div>
      <span>Scroll untuk lanjut</span>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════════
     CARA KERJA
══════════════════════════════════════════════ -->
<section id="cara-kerja">
  <div class="container">

    <div class="cara-kerja-header">
      <span class="section-label reveal">Cara Kerja</span>
      <h2 class="reveal reveal-delay-1">Mudah, Cepat, Bermakna</h2>
      <p class="reveal reveal-delay-2">Sajira dirancang agar siapa pun bisa mulai dalam hitungan menit.</p>
    </div>

    <!-- Tabs -->
    <div class="ck-tabs reveal reveal-delay-2">
      <button class="ck-tab active" data-target="ck-consumer">Sebagai Konsumen</button>
      <button class="ck-tab"        data-target="ck-merchant">Sebagai Merchant</button>
    </div>

    <!-- Consumer Steps -->
    <div class="ck-steps active" id="ck-consumer">
      <div class="ck-step reveal">
        <div class="ck-step-num">01</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <h3>Temukan Merchant</h3>
        <p>Gunakan peta interaktif untuk menemukan merchant surplus terdekat dari lokasimu.</p>
      </div>
      <div class="ck-step reveal reveal-delay-1">
        <div class="ck-step-num">02</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        <h3>Pilih Makanan Surplus</h3>
        <p>Telusuri produk sisa produksi pilihan — masih segar, layak konsumsi, harga lebih hemat.</p>
      </div>
      <div class="ck-step reveal reveal-delay-2">
        <div class="ck-step-num">03</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        <h3>Pesan & Bayar</h3>
        <p>Tambah ke keranjang, pilih metode pembayaran, dan konfirmasi pesananmu dengan mudah.</p>
      </div>
      <div class="ck-step reveal reveal-delay-3">
        <div class="ck-step-num">04</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
        <h3>Ambil / Delivery</h3>
        <p>Pilih takeaway langsung ke toko atau minta dikirim ke alamatmu. Nikmati makananmu!</p>
      </div>
    </div>

    <!-- Merchant Steps -->
    <div class="ck-steps ck-steps-merchant" id="ck-merchant">
      <div class="ck-step reveal">
        <div class="ck-step-num">01</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        <h3>Upload Produk Surplus</h3>
        <p>Tambahkan produk sisa produksi dengan foto, harga, dan stok. Proses cepat dan mudah.</p>
      </div>
      <div class="ck-step reveal reveal-delay-1">
        <div class="ck-step-num">02</div>
        <svg class="ck-step-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        <h3>Kelola Pesanan</h3>
        <p>Terima notifikasi pesanan masuk, update status, dan kelola semua transaksi dari dashboard.</p>
      </div>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════════
     FITUR
══════════════════════════════════════════════ -->
<section id="fitur">
  <div class="container">

    <div class="fitur-header">
      <span class="section-label reveal">Fitur Unggulan</span>
      <h2 class="reveal reveal-delay-1">Semua yang Kamu Butuhkan</h2>
      <p class="reveal reveal-delay-2">Dirancang untuk pengalaman belanja surplus yang menyenangkan dan efisien.</p>
    </div>

    <div class="fitur-grid">

      <div class="fitur-card reveal">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 010 16c-4.418 0-8-3.582-8-8s3.582-8 8-8z"/><path d="M12 18v4M8 22h8"/></svg>
        <h3>Peta Merchant Terdekat</h3>
        <p>Temukan merchant surplus di sekitarmu dengan peta interaktif berbasis lokasi real-time.</p>
      </div>

      <div class="fitur-card reveal reveal-delay-1">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        <h3>Filter & Pencarian Cerdas</h3>
        <p>Filter berdasarkan kategori, radius, harga, dan rating untuk menemukan produk yang tepat.</p>
      </div>

      <div class="fitur-card reveal reveal-delay-2">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        <h3>Delivery & Takeaway</h3>
        <p>Pilih metode pengiriman sesuai kebutuhanmu — diantar ke rumah atau ambil langsung ke toko.</p>
      </div>

      <div class="fitur-card reveal">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        <h3>Chat Langsung dengan Merchant</h3>
        <p>Tanyakan ketersediaan produk, detail pesanan, atau negosiasi langsung dengan merchant.</p>
      </div>

      <div class="fitur-card reveal reveal-delay-1">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <h3>Ulasan & Rating</h3>
        <p>Baca ulasan nyata dari konsumen lain dan bagikan pengalamanmu untuk membantu sesama.</p>
      </div>

      <div class="fitur-card reveal reveal-delay-2">
        <svg class="fitur-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
        <h3>Notifikasi Real-time</h3>
        <p>Dapatkan update status pesanan, konfirmasi pembayaran, dan pesan baru secara instan.</p>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     DAMPAK
══════════════════════════════════════════════ -->
<section id="dampak">
  <div class="container">

    <div class="dampak-header">
      <span class="section-label reveal">Dampak Nyata</span>
      <h2 class="reveal reveal-delay-1">Bersama Kita Membuat<br><em style="font-style:italic;color:var(--brandy)">Perubahan</em></h2>
      <p class="reveal reveal-delay-2">Setiap pesanan di Sajira berkontribusi pada pengurangan food waste yang nyata.</p>
    </div>

    <div class="dampak-grid">

      <div class="dampak-card reveal">
        <svg class="dampak-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <div class="dampak-num">
          <span data-count="94" data-suffix="+">94+</span>
        </div>
        <p>Merchant Aktif</p>
      </div>

      <div class="dampak-card reveal reveal-delay-1">
        <svg class="dampak-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
        <div class="dampak-num">
          <span data-count="4" data-suffix="+">4+</span>
        </div>
        <p>Konsumen Terdaftar</p>
      </div>

      <div class="dampak-card reveal reveal-delay-2">
        <svg class="dampak-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
        <div class="dampak-num">
          <span data-count="20" data-suffix="+ kg">20+ kg</span>
        </div>
        <p>Food Waste Dicegah</p>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     TESTIMONI
══════════════════════════════════════════════ -->
<section id="testimoni">
  <div class="container">
    <div class="testi-header">
      <span class="section-label reveal">Testimoni</span>
      <h2 class="reveal reveal-delay-1">Kata Mereka Tentang Sajira</h2>
      <p class="reveal reveal-delay-2">Konsumen dan merchant sudah merasakan manfaatnya langsung.</p>
    </div>
  </div>

  <div class="testi-track-wrap">
    <div class="testi-track">

      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p>"Aplikasi ini benar-benar membantu! Saya bisa dapat makanan enak dengan harga sangat terjangkau. Merchant di sekitar rumah saya juga banyak pilihannya."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,#6A784D,#A4AC86)">A</div>
          <div><h4>Anisa Rahma</h4><span>Konsumen — Surabaya</span></div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p>"Sebagai pemilik resto, Sajira sangat membantu saya menjual sisa produksi yang masih layak. Tidak ada makanan yang terbuang sia-sia lagi!"</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,#33432B,#6A784D)">B</div>
          <div><h4>Budi Santoso</h4><span>Merchant — Sidoarjo</span></div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p>"Fitur chat langsung dengan merchant sangat berguna. Saya bisa tanya ketersediaan produk sebelum pesan. Pengiriman juga cepat dan tepat waktu."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,#DEC59E,#C4866D)">D</div>
          <div><h4>Dewi Kartika</h4><span>Konsumen — Gresik</span></div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p>"Harga jauh lebih murah dari biasanya tapi kualitasnya sama. Sekarang saya langganan beli di Sajira tiap hari. Recommended banget!"</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,#A4AC86,#DEC59E)">R</div>
          <div><h4>Rizky Pratama</h4><span>Konsumen — Surabaya</span></div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">★★★★★</div>
        <p>"Dashboard merchant-nya lengkap dan mudah digunakan. Bisa lihat semua pesanan, stok, dan pendapatan dalam satu halaman."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,#202808,#33432B)">S</div>
          <div><h4>Siti Nurhaliza</h4><span>Merchant — Malang</span></div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     CTA
══════════════════════════════════════════════ -->
<section id="cta">
  <div class="container">
    <div class="cta-inner">
      <span class="section-label reveal">Bergabung Sekarang</span>
      <h2 class="reveal reveal-delay-1">Siap Selamatkan Makanan<br>&amp; Hemat Lebih Banyak?</h2>
      <p class="reveal reveal-delay-2">Daftar gratis sekarang dan mulai temukan merchant sisa produksi terbaik di sekitarmu.</p>
      <div class="cta-buttons reveal reveal-delay-3">
        <a href="{{ route('register') }}" class="btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
          Daftar Sebagai Konsumen
        </a>
        <a href="{{ route('register') }}" class="btn-outline">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          Daftar Sebagai Merchant
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════ -->
<footer>
  <div class="container">
    <div class="footer-top">

      <div class="footer-brand">
        <a href="#" class="footer-logo">Sajira</a>
        <p>Platform sisa produksi makanan yang menghubungkan merchant lokal dengan konsumen. Hemat uang, kurangi food waste.</p>
        <div class="footer-social">
          <a href="#" class="social-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
          </a>
          <a href="#" class="social-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="#" class="social-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
          </a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Platform</h4>
        <ul>
          <li><a href="#cara-kerja">Cara Kerja</a></li>
          <li><a href="#fitur">Fitur</a></li>
          <li><a href="#dampak">Dampak</a></li>
          <li><a href="{{ route('register') }}">Daftar</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Untuk Merchant</h4>
        <ul>
          <li><a href="{{ route('register') }}">Daftar Merchant</a></li>
          <li><a href="{{ route('login') }}">Login Merchant</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Bantuan</h4>
        <ul>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Hubungi Kami</a></li>
          <li><a href="#">Kebijakan Privasi</a></li>
          <li><a href="#">Syarat &amp; Ketentuan</a></li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <p>© 2026 Sajira. Semua hak dilindungi.</p>
      <div class="footer-bottom-links">
        <a href="#">Privasi</a>
        <a href="#">Ketentuan</a>
        <a href="#">Cookie</a>
      </div>
    </div>
  </div>
</footer>

<!-- JS -->
<script src="{{ asset('landing/js/sequence.js') }}"></script>
<script src="{{ asset('landing/js/reveal.js') }}"></script>
<script src="{{ asset('landing/js/main.js') }}"></script>

</body>
</html>
